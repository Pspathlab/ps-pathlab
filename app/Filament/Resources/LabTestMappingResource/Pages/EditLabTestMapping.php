<?php

namespace App\Filament\Resources\LabTestMappingResource\Pages;

use App\Filament\Resources\LabTestMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLabTestMapping extends EditRecord
{
    protected static string $resource = LabTestMappingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
     protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id(); // ✅ Set updated_by during edit
        return $data;
    }
}
