<?php

namespace App\Filament\Resources\AdminAnnouncementResource\Pages;

use App\Filament\Resources\AdminAnnouncementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminAnnouncement extends EditRecord
{
    protected static string $resource = AdminAnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
