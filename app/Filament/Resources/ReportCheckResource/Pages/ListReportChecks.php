<?php

namespace App\Filament\Resources\ReportCheckResource\Pages;

use App\Filament\Resources\ReportCheckResource;
use Filament\Resources\Pages\ListRecords;

class ListReportChecks extends ListRecords
{
    protected static string $resource = ReportCheckResource::class;
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\ViewAction::make('legend')
                ->label('')
                ->view('filament.custom.report-check-legend'),
        ];
    }
}
