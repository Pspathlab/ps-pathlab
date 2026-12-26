<?php

namespace App\Filament\Resources\LabPrintSettingResource\Pages;

use App\Filament\Resources\LabPrintSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLabPrintSetting extends EditRecord
{
    protected static string $resource = LabPrintSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
