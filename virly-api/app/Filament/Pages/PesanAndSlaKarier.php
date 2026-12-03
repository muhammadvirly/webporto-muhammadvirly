<?php

namespace App\Filament\Pages;

use App\Http\Controllers\InquiryController;
use BackedEnum;
use Filament\Pages\Page;

class PesanAndSlaKarier extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Pesan & SLA Karier';

    protected static ?string $title = 'Pesan Masuk & SLA Karier';

    protected static ?string $slug = 'pesan-and-sla-karier';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.pages.pesan-and-sla-karier';

    protected function getViewData(): array
    {
        return array_merge(InquiryController::buildInboxPayload(), [
            'selectedInquiryParam' => request()->query('pesan') ?? request()->query('ticket'),
        ]);
    }
}
