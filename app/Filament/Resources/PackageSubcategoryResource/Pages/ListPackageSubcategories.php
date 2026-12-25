<?php

namespace App\Filament\Resources\PackageSubcategoryResource\Pages;

use App\Filament\Resources\PackageSubcategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPackageSubcategories extends ListRecords
{
    protected static string $resource = PackageSubcategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
