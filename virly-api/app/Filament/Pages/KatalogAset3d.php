<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class KatalogAset3d extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Katalog Aset 3D';

    protected static ?string $title = 'Katalog & Repositori Aset 3D';

    protected static ?string $slug = 'katalog-aset-3d';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.katalog-aset-3d';
}