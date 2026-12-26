<?php

namespace App\Filament\Resources\LabTestMappingResource\Pages;

use App\Filament\Resources\LabTestMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLabTestMappings extends ListRecords
{
    protected static string $resource = LabTestMappingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
