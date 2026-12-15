<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CareerInquiry extends Model
{
    protected $table = 'career_inquiries';

    public const CATEGORIES = ['Kontrak', 'Karier'];

    protected $fillable = [
        'ticket_code',
        'sender_name',
        'sender_email',
        'sender_role',
        'organization',
        'category',
        'engagement_type',
        'subject',
        'message',
        'status',
        'reply_draft',
        'reply_message',
        'replied_at',
        'sla_due_at',
        'response_hours',
        'is_sla_met',
        'source',
    ];

    protected $casts = [
        'replied_at'     => 'datetime',
        'sla_due_at'     => 'datetime',
        'response_hours' => 'float',
        'is_sla_met'     => 'boolean',
    ];

    public static function nextTicketCode(): string
    {
        $maxId = (int) (self::max('id') ?? 0);

        return '#INQ-' . str_pad((string) ($maxId + 1), 3, '0', STR_PAD_LEFT);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->sender_name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'IN';
    }

    public static function computeMetrics(?Collection $items = null, int $slaTargetHours = 24, int $slaWarningHours = 6): array
    {
        $all = $items ?? self::all();
        $total = $all->count();
        $kontrakCount = $all->where('category', 'Kontrak')->count();
        $karierCount = $all->where('category', 'Karier')->count();

        $replied = $all->where('status', 'replied');
        $repliedCount = $replied->count();
        $waiting = $all->whereIn('status', ['pending', 'draft']);
        $waitingCount = $waiting->count();

        $now = now();
        $nearSlaCount = $waiting->filter(function (self $item) use ($now, $slaWarningHours) {
            if (!$item->sla_due_at) {
                return false;
            }
            $secondsLeft = $now->diffInSeconds($item->sla_due_at, false);

            return $secondsLeft <= ($slaWarningHours * 3600);
        })->count();

        $responseHoursList = $replied->pluck('response_hours')->filter(fn ($v) => $v !== null);
        $avgResponseHours = $responseHoursList->count() > 0
            ? round((float) $responseHoursList->avg(), 1)
            : 0.0;

        $evaluated = $replied->filter(fn (self $item) => $item->is_sla_met !== null);
        $slaMetCount = $evaluated->where('is_sla_met', true)->count();
        $slaEvaluatedCount = $evaluated->count();
        $slaCompliance = $slaEvaluatedCount > 0
            ? round(($slaMetCount / $slaEvaluatedCount) * 100, 1)
            : 100.0;

        return [
            'total_count'         => $total,
            'kontrak_count'       => $kontrakCount,
            'karier_count'        => $karierCount,
            'replied_count'       => $repliedCount,
            'waiting_count'       => $waitingCount,
            'near_sla_count'      => $nearSlaCount,
            'avg_response_hours'  => $avgResponseHours,
            'sla_compliance_rate' => $slaCompliance,
            'sla_met_count'       => $slaMetCount,
            'sla_evaluated_count' => $slaEvaluatedCount,
            'sla_target_hours'    => $slaTargetHours,
            'sla_warning_hours'   => $slaWarningHours,
        ];
    }

    public function toFrontendArray(int $slaWarningHours = 6): array
    {
        $now = now();
        $secondsLeft = $this->sla_due_at ? $now->diffInSeconds($this->sla_due_at, false) : 0;
        $isReplied = $this->status === 'replied';
        $isOverdue = !$isReplied && $this->sla_due_at && $secondsLeft < 0;
        $isNearSla = !$isReplied && $this->sla_due_at && $secondsLeft <= ($slaWarningHours * 3600);

        if ($isReplied) {
            $slaRemainingLabel = $this->is_sla_met === false ? 'Melewati SLA' : 'SLA Aman';
        } elseif (!$this->sla_due_at) {
            $slaRemainingLabel = 'Aktif';
        } elseif ($secondsLeft <= 0) {
            $overSeconds = abs($secondsLeft);
            $overHours = (int) floor($overSeconds / 3600);
            $overMins = (int) floor(($overSeconds % 3600) / 60);
            $slaRemainingLabel = $overHours > 0 ? "Lewat {$overHours}j {$overMins}m" : "Lewat {$overMins}m";
        } else {
            $hours = (int) floor($secondsLeft / 3600);
            $mins = (int) floor(($secondsLeft % 3600) / 60);
            $slaRemainingLabel = $hours > 0 ? "Sisa {$hours}j {$mins}m" : "Sisa {$mins}m";
        }

        return [
            'id'                    => $this->id,
            'ticket_code'           => $this->ticket_code,
            'initials'              => $this->initials,
            'sender_name'           => $this->sender_name,
            'sender_email'          => $this->sender_email,
            'sender_role'           => $this->sender_role,
            'organization'          => $this->organization,
            'category'              => $this->category,
            'engagement_type'       => $this->engagement_type,
            'subject'               => $this->subject,
            'message'               => $this->message,
            'status'                => $this->status,
            'reply_draft'           => $this->reply_draft,
            'reply_message'         => $this->reply_message,
            'replied_at'            => $this->replied_at?->toIso8601String(),
            'sla_due_at'            => $this->sla_due_at?->toIso8601String(),
            'sla_remaining_seconds' => $secondsLeft,
            'sla_remaining_label'   => $slaRemainingLabel,
            'is_near_sla'           => $isNearSla,
            'is_overdue'            => $isOverdue,
            'created_human'         => $this->created_at?->diffForHumans() ?? 'Baru saja',
            'created_at_ts'         => $this->created_at?->timestamp ?? time(),
        ];
    }
}
