<?php

namespace App\Filament\Resources\CollectionBoyResource\Pages;

use App\Filament\Resources\CollectionBoyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCollectionBoy extends EditRecord
{
    protected static string $resource = CollectionBoyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
