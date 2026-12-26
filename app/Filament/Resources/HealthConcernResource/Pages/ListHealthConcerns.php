<?php

namespace App\Filament\Resources\HealthConcernResource\Pages;

use App\Filament\Resources\HealthConcernResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHealthConcerns extends ListRecords
{
    protected static string $resource = HealthConcernResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
