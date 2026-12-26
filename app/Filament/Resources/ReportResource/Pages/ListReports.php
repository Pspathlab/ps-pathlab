<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Filament\Resources\ReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;
   	public function getTableRecordKey($record): string
		{
		    return (string) $record->record_id;
		}
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\ViewAction::make('legend')
                ->label('')
                ->view('filament.custom.report-legend'),
        ];
    }
    
}
