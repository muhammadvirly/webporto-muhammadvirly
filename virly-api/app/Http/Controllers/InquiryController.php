<?php

namespace App\Http\Controllers;

use App\Http\Requests\CareerInquiryRequest;
use App\Http\Requests\InquiryReplyRequest;
use App\Http\Requests\SlaSettingRequest;
use App\Http\Requests\SystemSettingRequest;
use App\Models\Asset3d;
use App\Models\CareerInquiry;
use App\Models\HeroSlide;
use App\Models\PipelineStep;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class InquiryController extends Controller
{
    public function storePublic(CareerInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $sla = SiteSetting::current()->toSlaArray();
        $inquiry = $this->createInquiry($request->validated(), $sla['sla_target_hours'], 'public_portfolio');

        return $this->respondSuccess($request, 'Pesan kerja sama berhasil dikirim.', [
            'data' => $inquiry->toFrontendArray($sla['sla_warning_hours']),
        ], 201);
    }

    public function storeAdmin(CareerInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $sla = SiteSetting::current()->toSlaArray();
        $inquiry = $this->createInquiry($request->validated(), $sla['sla_target_hours'], 'admin_manual');
        $payload = self::buildInboxPayload();

        return $this->respondSuccess($request, 'Tiket pesan baru berhasil ditambahkan.', array_merge([
            'data' => $inquiry->toFrontendArray($sla['sla_warning_hours']),
        ], $payload), 201);
    }

    public function reply(InquiryReplyRequest $request, CareerInquiry $inquiry): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $sla = SiteSetting::current()->toSlaArray();

        if ($validated['action'] === 'draft') {
            $draftText = trim((string) ($validated['reply_content'] ?? ''));
            $inquiry->reply_draft = $draftText;
            if ($inquiry->status !== 'replied') {
                $inquiry->status = $draftText !== '' ? 'draft' : 'pending';
            }
            $inquiry->save();
            $message = 'Draft balasan berhasil disimpan.';
        } else {
            $now = now();
            $createdAt = $inquiry->created_at ?? $now;
            $responseHours = round(max(0.1, abs($now->diffInSeconds($createdAt)) / 3600), 1);
            $isSlaMet = $inquiry->sla_due_at ? $now->lte($inquiry->sla_due_at) : true;

            $inquiry->reply_message = trim((string) $validated['reply_content']);
            $inquiry->reply_draft = $inquiry->reply_message;
            $inquiry->status = 'replied';
            $inquiry->replied_at = $now;
            $inquiry->response_hours = $responseHours;
            $inquiry->is_sla_met = $isSlaMet;
            $inquiry->save();
            $message = 'Balasan berhasil dikirim dan status tiket diperbarui.';
        }

        $payload = self::buildInboxPayload();

        return $this->respondSuccess($request, $message, array_merge([
            'data' => $inquiry->fresh()->toFrontendArray($sla['sla_warning_hours']),
        ], $payload));
    }

    public function destroy(Request $request, CareerInquiry $inquiry): JsonResponse|RedirectResponse
    {
        $inquiry->delete();

        return $this->respondSuccess($request, 'Tiket pesan berhasil dihapus.', self::buildInboxPayload());
    }

    public function updateSla(SlaSettingRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $targetHours = (int) $validated['sla_target_hours'];
        $warningHours = min($targetHours, (int) $validated['sla_warning_hours']);
        $autoNotify = (bool) ($validated['sla_auto_notify'] ?? false);

        $setting = $this->firstOrCreateSetting();
        $setting->update([
            'sla_target_hours'  => $targetHours,
            'sla_warning_hours' => $warningHours,
            'sla_auto_notify'   => $autoNotify,
        ]);

        // Sinkronkan tenggat SLA tiket yang masih aktif menunggu balasan
        CareerInquiry::whereIn('status', ['pending', 'draft'])->get()->each(function (CareerInquiry $item) use ($targetHours) {
            $base = $item->created_at ?? now();
            $item->sla_due_at = $base->copy()->addHours($targetHours);
            $item->save();
        });

        return $this->respondSuccess(
            $request,
            'Pengaturan SLA berhasil diperbarui.',
            self::buildInboxPayload()
        );
    }

    public function updateSystem(SystemSettingRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        if (!empty($validated['new_password'])) {
            if (!$user) {
                return $this->validationError($request, 'current_password', 'Pengguna tidak terautentikasi.');
            }
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return $this->validationError($request, 'current_password', 'Kata sandi saat ini tidak sesuai.');
            }
            $user->password = Hash::make($validated['new_password']);
        }

        if (!empty($validated['admin_email']) && $user && $validated['admin_email'] !== $user->email) {
            $emailExists = User::where('email', $validated['admin_email'])
                ->where('id', '!=', $user->id)
                ->exists();
            if ($emailExists) {
                return $this->validationError($request, 'admin_email', 'Alamat email sudah digunakan oleh akun lain.');
            }
            $user->email = trim($validated['admin_email']);
        }

        $user?->save();

        $setting = $this->firstOrCreateSetting();
        $whatsappClean = isset($validated['whatsapp_number']) && trim((string) $validated['whatsapp_number']) !== ''
            ? preg_replace('/[^0-9]/', '', (string) $validated['whatsapp_number'])
            : $setting->whatsapp_number;

        $setting->update([
            'ga_measurement_id'      => trim((string) ($validated['ga_measurement_id'] ?? '')) ?: null,
            'open_for_opportunities' => (bool) ($validated['open_for_opportunities'] ?? false),
            'show_contact_form'      => (bool) ($validated['show_contact_form'] ?? false),
            'portfolio_theme'        => $validated['portfolio_theme'],
            'whatsapp_number'        => $whatsappClean ?: SiteSetting::defaults()['whatsapp_number'],
        ]);

        return $this->respondSuccess($request, 'Pengaturan sistem berhasil disimpan.', [
            'data'        => $setting->fresh()->toSystemArray(),
            'admin_email' => $user?->email,
        ]);
    }

    public function exportSystemJson(Request $request): Response
    {
        $payload = [
            'exported_at'     => now()->toIso8601String(),
            'system_settings' => SiteSetting::current()->toSystemArray(),
            'profile'         => SiteSetting::current()->toProfileArray(),
            'hero_slides'     => HeroSlide::orderBy('sort_order')->orderBy('id')->get(),
            'assets_3d'       => Asset3d::orderBy('sort_order')->orderBy('id')->get(),
            'pipeline_steps'  => PipelineStep::orderBy('sort_order')->orderBy('step_number')->get(),
            'projects'        => Project::orderBy('sort_order')->orderByDesc('id')->get(),
            'career_inquiries'=> CareerInquiry::orderByDesc('id')->get(),
        ];

        $filename = 'virly-studio-backup-' . now()->format('Ymd-His') . '.json';

        return response(
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            200,
            [
                'Content-Type'        => 'application/json',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]
        );
    }

    public function logoutOtherSessions(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $removed = 0;

        if ($user && config('session.driver') === 'database' && Schema::hasTable(config('session.table', 'sessions'))) {
            $removed = DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return $this->respondSuccess($request, "Sesi perangkat lain berhasil dibersihkan ({$removed} sesi diakhiri).", [
            'removed_count' => $removed,
        ]);
    }

    public static function buildInboxPayload(): array
    {
        $sla = SiteSetting::current()->toSlaArray();
        $items = CareerInquiry::orderByDesc('created_at')->orderByDesc('id')->get();
        $metrics = CareerInquiry::computeMetrics($items, $sla['sla_target_hours'], $sla['sla_warning_hours']);

        return [
            'inquiries' => $items->map(fn (CareerInquiry $item) => $item->toFrontendArray($sla['sla_warning_hours']))->values()->all(),
            'metrics'   => $metrics,
            'sla'       => $sla,
        ];
    }

    private function createInquiry(array $validated, int $slaTargetHours, string $source): CareerInquiry
    {
        return CareerInquiry::create([
            'ticket_code'     => CareerInquiry::nextTicketCode(),
            'sender_name'     => trim($validated['sender_name']),
            'sender_email'    => trim($validated['sender_email']),
            'sender_role'     => trim((string) ($validated['sender_role'] ?? '')) ?: null,
            'organization'    => trim((string) ($validated['organization'] ?? '')) ?: null,
            'category'        => $validated['category'],
            'engagement_type' => trim((string) ($validated['engagement_type'] ?? '')) ?: $validated['category'],
            'subject'         => trim($validated['subject']),
            'message'         => trim($validated['message']),
            'status'          => 'pending',
            'sla_due_at'      => now()->addHours($slaTargetHours),
            'source'          => $source,
        ]);
    }

    private function firstOrCreateSetting(): SiteSetting
    {
        return SiteSetting::first() ?? SiteSetting::create(SiteSetting::defaults());
    }

    private function respondSuccess(Request $request, string $message, array $payload = [], int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'ok'      => true,
                'message' => $message,
            ], $payload), $status);
        }

        return back()->with('status', $message);
    }

    private function validationError(Request $request, string $field, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => false,
                'message' => $message,
                'errors'  => [$field => [$message]],
            ], 422);
        }

        return back()->withErrors([$field => $message])->withInput();
    }
}
