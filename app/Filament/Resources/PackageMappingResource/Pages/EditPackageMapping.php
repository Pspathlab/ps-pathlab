<?php

namespace App\Filament\Resources\PackageMappingResource\Pages;

use App\Filament\Resources\PackageMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPackageMapping extends EditRecord
{
    protected static string $resource = PackageMappingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
