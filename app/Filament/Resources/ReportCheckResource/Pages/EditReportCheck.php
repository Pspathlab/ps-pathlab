<?php

namespace App\Filament\Resources\ReportCheckResource\Pages;

use App\Filament\Resources\ReportCheckResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReportCheck extends EditRecord
{
    protected static string $resource = ReportCheckResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
