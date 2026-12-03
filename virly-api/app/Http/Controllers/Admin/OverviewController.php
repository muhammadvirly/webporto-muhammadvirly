<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset3d;
use App\Models\CareerInquiry;
use App\Models\HeroSlide;
use App\Models\PipelineStep;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

class OverviewController extends Controller
{
    public function realtimeData(): JsonResponse
    {
        return response()->json(self::buildOverviewPayload());
    }

    public static function buildOverviewPayload(): array
    {
        $setting = SiteSetting::current();
        $sla = $setting->toSlaArray();
        $system = $setting->toSystemArray();
        $profile = $setting->toProfileArray();

        // 1. Slideshow Video (hero_slides)
        $slidesAll = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $slidesTotal = $slidesAll->count();
        $slidesActive = $slidesAll->where('is_active', true)->count();
        $slidesInactive = $slidesTotal - $slidesActive;

        $slidesList = $slidesAll->take(6)->map(fn (HeroSlide $s) => [
            'id'            => $s->id,
            'title'         => $s->title,
            'video_path'    => $s->video_path,
            'video_url'     => $s->video_url,
            'is_active'     => (bool) $s->is_active,
            'sort_order'    => (int) $s->sort_order,
            'updated_human' => $s->updated_at?->diffForHumans() ?? 'Baru saja',
            'updated_ts'    => $s->updated_at?->timestamp ?? time(),
        ])->values()->all();

        // 2. Katalog Aset 3D (assets_3d)
        $assetsAll = Asset3d::orderBy('sort_order')->orderBy('id')->get();
        $assetsTotal = $assetsAll->count();
        $assetsActive = $assetsAll->where('is_active', true)->count();
        $assetsDraft = $assetsTotal - $assetsActive;

        $catCounts = [];
        foreach (Asset3d::CATEGORIES as $category) {
            $catCounts[$category] = $assetsAll->where('category', $category)->count();
        }

        $assetsList = $assetsAll->take(6)->map(fn (Asset3d $a) => [
            'id'            => $a->id,
            'name'          => $a->name,
            'category'      => $a->category,
            'description'   => $a->description,
            'display_mode'  => $a->display_mode,
            'image_url'     => $a->image_url,
            'sketchfab_uid' => $a->sketchfab_uid,
            'is_active'     => (bool) $a->is_active,
            'sort_order'    => (int) $a->sort_order,
            'updated_human' => $a->updated_at?->diffForHumans() ?? 'Baru saja',
            'updated_ts'    => $a->updated_at?->timestamp ?? time(),
        ])->values()->all();

        // 3. Pipeline & SOP (pipeline_steps)
        $stepsAll = PipelineStep::orderBy('sort_order')->orderBy('step_number')->orderBy('id')->get();
        $stepsTotal = $stepsAll->count();
        $stepsActive = $stepsAll->where('is_active', true)->count();
        $activeStepsOnly = $stepsAll->where('is_active', true)->values();
        $firstStepTitle = $activeStepsOnly->first()?->title ?? $stepsAll->first()?->title;
        $lastStepTitle = $activeStepsOnly->last()?->title ?? $stepsAll->last()?->title;
        $pipelineRangeText = ($firstStepTitle && $lastStepTitle && $firstStepTitle !== $lastStepTitle)
            ? "{$firstStepTitle} s/d {$lastStepTitle}"
            : ($firstStepTitle ?: 'Belum ada tahapan pipeline');

        $stepsList = $stepsAll->map(fn (PipelineStep $st) => [
            'id'           => $st->id,
            'step_number'  => $st->step_number,
            'title'        => $st->title,
            'description'  => $st->description,
            'tools'        => $st->tools ?? [],
            'icon'         => $st->icon ?: 'layers',
            'accent_color' => $st->accent_color ?: 'orange',
            'is_active'    => (bool) $st->is_active,
            'sort_order'   => (int) $st->sort_order,
        ])->values()->all();

        // 4. Project Experience (projects)
        $projectsAll = Project::orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id')->get();
        $projectsTotal = $projectsAll->count();
        $projectsPublished = $projectsAll->where('is_published', true)->count();
        $projectsFeatured = $projectsAll->where('is_published', true)->where('is_featured', true)->count();
        $projectCategories = $projectsAll->pluck('category')->filter()->unique()->values()->all();
        $projectCategoriesText = count($projectCategories) > 0
            ? implode(', ', array_slice($projectCategories, 0, 3))
            : 'Belum ada proyek';

        $projectsList = $projectsAll->take(6)->map(fn (Project $p) => [
            'id'            => $p->id,
            'category'      => $p->category,
            'title'         => $p->title,
            'role'          => $p->role,
            'description'   => $p->description,
            'thumbnail_url' => $p->thumbnail_url,
            'tech_stack'    => $p->tech_stack ?? [],
            'is_published'  => (bool) $p->is_published,
            'is_featured'   => (bool) $p->is_featured,
            'updated_human' => $p->updated_at?->diffForHumans() ?? 'Baru saja',
        ])->values()->all();

        // 5. Pesan Masuk & SLA Karier (career_inquiries)
        $hasInquiriesTable = Schema::hasTable('career_inquiries');
        $inquiriesAll = $hasInquiriesTable
            ? CareerInquiry::orderByDesc('created_at')->orderByDesc('id')->get()
            : collect();
        $inquiryMetrics = $hasInquiriesTable
            ? CareerInquiry::computeMetrics($inquiriesAll, $sla['sla_target_hours'], $sla['sla_warning_hours'])
            : [
                'total_count'         => 0,
                'kontrak_count'       => 0,
                'karier_count'        => 0,
                'replied_count'       => 0,
                'waiting_count'       => 0,
                'near_sla_count'      => 0,
                'avg_response_hours'  => 0.0,
                'sla_compliance_rate' => 100.0,
                'sla_met_count'       => 0,
                'sla_evaluated_count' => 0,
                'sla_target_hours'    => $sla['sla_target_hours'],
                'sla_warning_hours'   => $sla['sla_warning_hours'],
            ];

        // Prioritaskan pesan yang menunggu balasan (diurutkan SLA terdekat), lalu yang terbaru
        $sortedForOverview = $inquiriesAll->sortBy(function (CareerInquiry $inq) {
            $isReplied = $inq->status === 'replied' ? 1 : 0;
            $dueTs = $inq->sla_due_at?->timestamp ?? PHP_INT_MAX;

            return [$isReplied, $dueTs, -($inq->id)];
        })->values();

        $inquiriesList = $sortedForOverview->take(5)->map(function (CareerInquiry $inq) use ($sla) {
            $arr = $inq->toFrontendArray($sla['sla_warning_hours']);
            $arr['reply_url'] = url('/admin/pesan-and-sla-karier') . '?pesan=' . $inq->id;

            return $arr;
        })->values()->all();

        // 6. Kesehatan Node & Storage (storage/app/public)
        $storageStats = self::measurePublicStorage();

        // 7. Log Aktivitas Admin Dinamis lintas seluruh modul
        $activities = self::buildActivityLog($slidesAll, $assetsAll, $stepsAll, $projectsAll, $inquiriesAll, $setting);

        $kpis = [
            'slides' => [
                'total'    => $slidesTotal,
                'active'   => $slidesActive,
                'inactive' => $slidesInactive,
                'headline' => "{$slidesActive} Video Aktif",
                'badge'    => $slidesActive > 0 ? 'Live di Hero' : 'Belum Aktif',
                'subtext'  => "{$slidesTotal} Total Slide • {$slidesInactive} Nonaktif",
            ],
            'assets' => [
                'total'       => $assetsTotal,
                'active'      => $assetsActive,
                'draft'       => $assetsDraft,
                'by_category' => $catCounts,
                'headline'    => "{$assetsTotal} Model 3D",
                'badge'       => "{$assetsActive} Publ, {$assetsDraft} Draft",
                'subtext'     => "{$catCounts['Karakter']} Karakter • {$catCounts['Property/Prop']} Prop • {$catCounts['Environment']} Env • {$catCounts['Kendaraan/Senjata']} Kendaraan",
            ],
            'pipeline' => [
                'total'    => $stepsTotal,
                'active'   => $stepsActive,
                'headline' => "{$stepsActive} Tahapan",
                'badge'    => $stepsTotal > 0 ? round(($stepsActive / $stepsTotal) * 100) . '% Aktif' : 'Kosong',
                'subtext'  => $pipelineRangeText,
            ],
            'projects' => [
                'total'     => $projectsTotal,
                'published' => $projectsPublished,
                'featured'  => $projectsFeatured,
                'headline'  => "{$projectsPublished} Terpublikasi",
                'badge'     => "{$projectsFeatured} Unggulan",
                'subtext'   => "{$projectsTotal} Total • {$projectCategoriesText}",
            ],
            'inquiries' => [
                'total'            => $inquiryMetrics['total_count'],
                'waiting'          => $inquiryMetrics['waiting_count'],
                'near_sla'         => $inquiryMetrics['near_sla_count'],
                'replied'          => $inquiryMetrics['replied_count'],
                'avg_hours'        => $inquiryMetrics['avg_response_hours'],
                'compliance_rate'  => $inquiryMetrics['sla_compliance_rate'],
                'sla_target_hours' => $sla['sla_target_hours'],
                'headline'         => "{$inquiryMetrics['total_count']} Masuk",
                'badge'            => $inquiryMetrics['near_sla_count'] > 0
                    ? "{$inquiryMetrics['near_sla_count']} Kritis SLA"
                    : ($inquiryMetrics['waiting_count'] > 0
                        ? "{$inquiryMetrics['waiting_count']} Menunggu"
                        : "< {$sla['sla_target_hours']}j Terjaga"),
                'subtext'          => "{$inquiryMetrics['waiting_count']} butuh aksi • Rata2 {$inquiryMetrics['avg_response_hours']} jam",
            ],
            'storage' => $storageStats,
        ];

        $versionSource = json_encode([
            $kpis,
            $slidesList,
            $assetsList,
            $stepsList,
            $projectsList,
            $inquiriesList,
            $activities,
            $system,
        ]);

        return [
            'version'    => sha1((string) $versionSource),
            'updated_at' => now()->format('H:i:s'),
            'kpis'       => $kpis,
            'slides'     => $slidesList,
            'assets'     => $assetsList,
            'pipeline'   => $stepsList,
            'projects'   => $projectsList,
            'inquiries'  => $inquiriesList,
            'activities' => $activities,
            'system'     => $system,
            'profile'    => $profile,
        ];
    }

    private static function measurePublicStorage(): array
    {
        $publicStoragePath = storage_path('app/public');
        $totalBytes = 0;
        $fileCount = 0;

        if (is_dir($publicStoragePath)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($publicStoragePath, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                    $totalBytes += $file->getSize();
                    $fileCount++;
                }
            }
        }

        $usedLabel = self::formatBytes($totalBytes);
        $diskTotal = @disk_total_space($publicStoragePath) ?: 0;
        $diskFree = @disk_free_space($publicStoragePath) ?: 0;
        $diskUsedPct = $diskTotal > 0 ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1) : 0.0;
        $diskFreeLabel = $diskTotal > 0 ? self::formatBytes((int) $diskFree) : 'Tersedia';

        return [
            'bytes'           => $totalBytes,
            'used_label'      => $usedLabel,
            'file_count'      => $fileCount,
            'disk_used_pct'   => $diskUsedPct,
            'disk_free_label' => $diskFreeLabel,
            'headline'        => "{$fileCount} Berkas Media",
            'badge'           => 'Sistem Prima',
            'subtext'         => "Upload: {$usedLabel} • Free: {$diskFreeLabel}",
        ];
    }

    private static function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return ($power === 0 ? (string) $bytes : number_format($value, 1)) . ' ' . $units[$power];
    }

    private static function buildActivityLog($slides, $assets, $steps, $projects, $inquiries, SiteSetting $setting): array
    {
        $events = collect();

        foreach ($inquiries->take(4) as $inq) {
            $isReplied = $inq->status === 'replied';
            $ts = ($isReplied && $inq->replied_at ? $inq->replied_at : $inq->updated_at) ?? $inq->created_at ?? now();
            $events->push([
                'module'       => 'Pesan & SLA',
                'icon'         => $isReplied ? 'mark_email_read' : 'mark_email_unread',
                'title'        => $isReplied ? "Balasan dikirim ke {$inq->sender_name}" : "Pesan baru dari {$inq->sender_name}",
                'detail'       => "{$inq->ticket_code} • {$inq->category} — {$inq->subject}",
                'status_badge' => $isReplied ? 'Dibalas' : ($inq->status === 'draft' ? 'Draft' : 'Menunggu'),
                'time_human'   => $ts->diffForHumans(),
                'timestamp'    => $ts->timestamp,
                'url'          => url('/admin/pesan-and-sla-karier') . '?pesan=' . $inq->id,
            ]);
        }

        foreach ($slides->sortByDesc('updated_at')->take(3) as $slide) {
            $ts = $slide->updated_at ?? $slide->created_at ?? now();
            $events->push([
                'module'       => 'Slideshow',
                'icon'         => 'slideshow',
                'title'        => "Slide: {$slide->title}",
                'detail'       => ($slide->is_active ? 'Aktif di Hero Showcase' : 'Disembunyikan') . " • Urutan #{$slide->sort_order}",
                'status_badge' => $slide->is_active ? 'Aktif' : 'Nonaktif',
                'time_human'   => $ts->diffForHumans(),
                'timestamp'    => $ts->timestamp,
                'url'          => url('/admin/kelola-slideshow-video'),
            ]);
        }

        foreach ($assets->sortByDesc('updated_at')->take(3) as $asset) {
            $ts = $asset->updated_at ?? $asset->created_at ?? now();
            $events->push([
                'module'       => 'Aset 3D',
                'icon'         => 'deployed_code',
                'title'        => "Aset 3D: {$asset->name}",
                'detail'       => "{$asset->category} • Mode " . strtoupper($asset->display_mode),
                'status_badge' => $asset->is_active ? 'Publik' : 'Draft',
                'time_human'   => $ts->diffForHumans(),
                'timestamp'    => $ts->timestamp,
                'url'          => url('/admin/katalog-aset-3d'),
            ]);
        }

        foreach ($steps->sortByDesc('updated_at')->take(2) as $step) {
            $ts = $step->updated_at ?? $step->created_at ?? now();
            $events->push([
                'module'       => 'Pipeline',
                'icon'         => 'account_tree',
                'title'        => "Pipeline #{$step->step_number}: {$step->title}",
                'detail'       => implode(', ', array_slice($step->tools ?? [], 0, 3)) ?: 'Tahapan SOP Studio',
                'status_badge' => $step->is_active ? 'Aktif' : 'Nonaktif',
                'time_human'   => $ts->diffForHumans(),
                'timestamp'    => $ts->timestamp,
                'url'          => url('/admin/pipeline-and-sop'),
            ]);
        }

        foreach ($projects->sortByDesc('updated_at')->take(3) as $proj) {
            $ts = $proj->updated_at ?? $proj->created_at ?? now();
            $events->push([
                'module'       => 'Proyek',
                'icon'         => 'verified',
                'title'        => "Proyek: {$proj->title}",
                'detail'       => "{$proj->category} • {$proj->role}",
                'status_badge' => $proj->is_published ? ($proj->is_featured ? 'Unggulan' : 'Live') : 'Draft',
                'time_human'   => $ts->diffForHumans(),
                'timestamp'    => $ts->timestamp,
                'url'          => url('/admin/pengalaman-proyek'),
            ]);
        }

        if ($setting->exists && $setting->updated_at) {
            $events->push([
                'module'       => 'Konfigurasi',
                'icon'         => 'settings',
                'title'        => 'Profil & Pengaturan Sistem diperbarui',
                'detail'       => "SLA < {$setting->sla_target_hours}j • Tema " . ucfirst($setting->portfolio_theme ?? 'light'),
                'status_badge' => 'Tersimpan',
                'time_human'   => $setting->updated_at->diffForHumans(),
                'timestamp'    => $setting->updated_at->timestamp,
                'url'          => url('/admin/pengaturan-sistem'),
            ]);
        }

        return $events->sortByDesc('timestamp')->take(8)->values()->all();
    }
}
