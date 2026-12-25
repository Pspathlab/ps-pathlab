<?php

namespace App\Filament\Resources\BrandingSettingResource\Pages;

use App\Filament\Resources\BrandingSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBrandingSettings extends ListRecords
{
    protected static string $resource = BrandingSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
