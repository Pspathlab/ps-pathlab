<?php

namespace App\Filament\Resources\SpecialtyCategoryResource\Pages;

use App\Filament\Resources\SpecialtyCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSpecialtyCategory extends EditRecord
{
    protected static string $resource = SpecialtyCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
