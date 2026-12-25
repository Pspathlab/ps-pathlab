<?php

namespace App\Filament\Resources\HealthConcernResource\Pages;

use App\Filament\Resources\HealthConcernResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHealthConcern extends EditRecord
{
    protected static string $resource = HealthConcernResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
