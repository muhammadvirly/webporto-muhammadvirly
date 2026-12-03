<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class KelolaSlideshowVideo extends Page
{
    protected static ?string $slug = 'kelola-slideshow-video';

    protected string $view = 'filament.pages.kelola-slideshow-video';

    public function getHeading(): string
    {
        return '';
    }
}