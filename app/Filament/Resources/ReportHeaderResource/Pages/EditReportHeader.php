<?php

namespace App\Filament\Resources\ReportHeaderResource\Pages;

use App\Filament\Resources\ReportHeaderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReportHeader extends EditRecord
{
    protected static string $resource = ReportHeaderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
