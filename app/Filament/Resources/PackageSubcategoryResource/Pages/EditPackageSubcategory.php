<?php

namespace App\Filament\Resources\PackageSubcategoryResource\Pages;

use App\Filament\Resources\PackageSubcategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPackageSubcategory extends EditRecord
{
    protected static string $resource = PackageSubcategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
