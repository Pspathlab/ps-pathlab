<?php

namespace App\Filament\Resources\ReportHeaderOnlineResource\Pages;

use App\Filament\Resources\ReportHeaderOnlineResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReportHeaderOnlines extends ListRecords
{
    protected static string $resource = ReportHeaderOnlineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
