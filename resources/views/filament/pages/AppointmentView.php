<?php

namespace App\Filament\Pages;

use App\Models\Appointment;
use Filament\Pages\Page;

class AppointmentView extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-eye';
    protected static string $view = 'filament.pages.appointment-view';

    public ?Appointment $appointment = null;

    // ✅ Define the slug with {record} placeholder
    public static function getSlug(): string
    {
        return 'appointment-view/{record}';
    }

    public function mount($record): void
    {
        $this->appointment = Appointment::with(['patient', 'lab', 'items.test', 'items.package'])
            ->findOrFail($record);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false; // Hide from sidebar
    }
}
