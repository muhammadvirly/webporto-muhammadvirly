<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class PipelineAndSop extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Pipeline & SOP';

    protected static ?string $title = 'Manajemen Pipeline Produksi 3D';

    protected static ?string $slug = 'pipeline-and-sop';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.pipeline-and-sop';
}