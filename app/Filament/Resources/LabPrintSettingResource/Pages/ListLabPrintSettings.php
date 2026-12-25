<?php

namespace App\Filament\Resources\LabPrintSettingResource\Pages;

use App\Filament\Resources\LabPrintSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabPrintSettings extends ListRecords
{
    protected static string $resource = LabPrintSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
