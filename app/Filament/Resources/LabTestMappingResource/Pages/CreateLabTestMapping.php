<?php

namespace App\Filament\Resources\LabTestMappingResource\Pages;

use App\Filament\Resources\LabTestMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLabTestMapping extends CreateRecord
{
    protected static string $resource = LabTestMappingResource::class;
	protected function mutateFormDataBeforeCreate(array $data): array
	{
	    $data['created_by'] = Auth::id();
	    $data['updated_by'] = Auth::id(); 
	    return $data;
	}
}
