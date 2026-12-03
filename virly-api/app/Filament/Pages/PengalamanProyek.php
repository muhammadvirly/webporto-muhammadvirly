<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class PengalamanProyek extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Pengalaman Proyek';

    protected static ?string $title = 'Manajemen Project Experience';

    protected static ?string $slug = 'pengalaman-proyek';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.pengalaman-proyek';
}