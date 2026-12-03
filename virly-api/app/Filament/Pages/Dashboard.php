<?php

namespace App\Filament\Pages;

use App\Http\Controllers\Admin\OverviewController;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getHeading(): string
    {
        return '';
    }

    protected function getViewData(): array
    {
        return OverviewController::buildOverviewPayload();
    }
}
