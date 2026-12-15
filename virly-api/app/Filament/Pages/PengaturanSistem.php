<?php

namespace App\Filament\Pages;

use App\Models\Asset3d;
use App\Models\CareerInquiry;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengaturanSistem extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Pengaturan Sistem';

    protected static ?string $title = 'Pengaturan Sistem & Konfigurasi Portofolio';

    protected static ?string $slug = 'pengaturan-sistem';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.pengaturan-sistem';

    protected function getViewData(): array
    {
        $storage = self::measureStorageBreakdown();
        $user = auth()->user();

        $activeSessions = [];
        $currentSessionId = session()->getId();

        if ($user && config('session.driver') === 'database' && Schema::hasTable(config('session.table', 'sessions'))) {
            $rows = DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->limit(5)
                ->get();

            foreach ($rows as $row) {
                $isCurrent = $row->id === $currentSessionId;
                $activeSessions[] = [
                    'id'          => $row->id,
                    'is_current'  => $isCurrent,
                    'ip_address'  => $row->ip_address ?: '127.0.0.1',
                    'user_agent'  => \Illuminate\Support\Str::limit((string) ($row->user_agent ?: 'Browser Session'), 60),
                    'last_active' => $isCurrent ? 'Online Sekarang' : \Carbon\Carbon::createFromTimestamp((int) $row->last_activity)->diffForHumans(),
                ];
            }
        }

        if (empty($activeSessions)) {
            $activeSessions[] = [
                'id'          => $currentSessionId ?: 'current',
                'is_current'  => true,
                'ip_address'  => request()->ip() ?: '127.0.0.1',
                'user_agent'  => \Illuminate\Support\Str::limit((string) (request()->userAgent() ?: 'Browser Aktif'), 60),
                'last_active' => 'Online Sekarang',
            ];
        }

        return [
            'system'           => SiteSetting::current()->toSystemArray(),
            'adminEmail'       => $user?->email ?? (string) env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com'),
            'activeSessions'   => $activeSessions,
            'storageStats'     => $storage,
            'contentSummary'   => [
                'slides_active'      => HeroSlide::where('is_active', true)->count(),
                'assets_active'      => Asset3d::where('is_active', true)->count(),
                'projects_published' => Project::where('is_published', true)->count(),
                'inquiries_total'    => Schema::hasTable('career_inquiries') ? CareerInquiry::count() : 0,
            ],
        ];
    }

    private static function measureStorageBreakdown(): array
    {
        $base = storage_path('app/public');
        $assetsBytes = self::dirSize($base . DIRECTORY_SEPARATOR . 'assets-3d');
        $slidesBytes = self::dirSize($base . DIRECTORY_SEPARATOR . 'hero-slides');
        $otherBytes = self::dirSize($base . DIRECTORY_SEPARATOR . 'projects')
            + self::dirSize($base . DIRECTORY_SEPARATOR . 'profile');

        $totalUploadBytes = $assetsBytes + $slidesBytes + $otherBytes;
        $diskTotal = @disk_total_space($base) ?: 0;
        $diskFree = @disk_free_space($base) ?: 0;
        $diskUsedPct = $diskTotal > 0 ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1) : 0.0;

        $denom = max(1, $totalUploadBytes);

        return [
            'total_upload_label' => self::fmtBytes($totalUploadBytes),
            'disk_total_label'   => $diskTotal > 0 ? self::fmtBytes((int) $diskTotal) : 'Server Disk',
            'disk_free_label'    => $diskFree > 0 ? self::fmtBytes((int) $diskFree) : 'Tersedia',
            'disk_used_pct'      => $diskUsedPct,
            'assets_label'       => self::fmtBytes($assetsBytes),
            'slides_label'       => self::fmtBytes($slidesBytes),
            'other_label'        => self::fmtBytes($otherBytes),
            'assets_pct'         => round(($assetsBytes / $denom) * 100, 1),
            'slides_pct'         => round(($slidesBytes / $denom) * 100, 1),
            'other_pct'          => round(($otherBytes / $denom) * 100, 1),
        ];
    }

    private static function dirSize(string $dir): int
    {
        if (!is_dir($dir)) {
            return 0;
        }
        $bytes = 0;
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($it as $file) {
            if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                $bytes += $file->getSize();
            }
        }

        return $bytes;
    }

    private static function fmtBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $val = $bytes / (1024 ** $pow);

        return ($pow === 0 ? (string) $bytes : number_format($val, 1)) . ' ' . $units[$pow];
    }
}
