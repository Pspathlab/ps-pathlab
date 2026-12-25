<?php

namespace App\Filament\Resources\CollectionCentreResource\Pages;

use App\Filament\Resources\CollectionCentreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCollectionCentre extends EditRecord
{
    protected static string $resource = CollectionCentreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
