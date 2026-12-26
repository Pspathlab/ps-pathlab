<?php

namespace App\Filament\Resources\CollectionBoyResource\Pages;

use App\Filament\Resources\CollectionBoyResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCollectionBoys extends ListRecords
{
    protected static string $resource = CollectionBoyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
