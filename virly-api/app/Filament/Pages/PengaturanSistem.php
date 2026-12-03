<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Pages\Page;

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
        return [
            'system'     => SiteSetting::current()->toSystemArray(),
            'adminEmail' => auth()->user()?->email ?? (string) env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com'),
        ];
    }
}
