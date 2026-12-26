<?php

namespace App\Filament\Resources\CallCenterEnquiryResource\Pages;

use App\Filament\Resources\CallCenterEnquiryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCallCenterEnquiries extends ListRecords
{
    protected static string $resource = CallCenterEnquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
