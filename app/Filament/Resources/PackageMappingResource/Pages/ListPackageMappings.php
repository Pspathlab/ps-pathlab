<?php

namespace App\Filament\Resources\PackageMappingResource\Pages;

use App\Filament\Resources\PackageMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPackageMappings extends ListRecords
{
    protected static string $resource = PackageMappingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
