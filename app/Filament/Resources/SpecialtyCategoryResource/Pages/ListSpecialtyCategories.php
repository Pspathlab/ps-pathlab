<?php

namespace App\Filament\Resources\SpecialtyCategoryResource\Pages;

use App\Filament\Resources\SpecialtyCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSpecialtyCategories extends ListRecords
{
    protected static string $resource = SpecialtyCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
