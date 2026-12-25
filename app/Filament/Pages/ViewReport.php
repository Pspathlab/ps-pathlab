<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Report;

class ViewReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-eye';
    protected static string $view = 'filament.pages.view-report';
     protected static bool $shouldRegisterNavigation = false;

    public ?Report $record = null;

    // Route must have {record} parameter
    public static function getRoute(): string
    {
        return '/reports/view/{record}';
    }

    // Mount receives the route parameter
    public function mount($record): void
    {
        $this->record = Report::findOrFail($record);
    }
}


