<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Pages\Page;

class ProfilArtist extends Page
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'Profil Artist';

    protected static ?string $slug = 'profil-artist';

    protected static bool $shouldRegisterNavigation = false;

    public function getTitle(): string
    {
        return 'Profil Studio & Identitas';
    }

    protected function getViewData(): array
    {
        return [
            'profile' => SiteSetting::current()->toProfileArray(),
        ];
    }

    public function getView(): string
    {
        return 'filament.pages.profil-artist';
    }
}
