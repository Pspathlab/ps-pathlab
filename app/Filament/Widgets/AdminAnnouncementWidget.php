<?php

namespace App\Filament\Widgets;

use App\Models\AdminAnnouncement;
use Filament\Widgets\Widget;

class AdminAnnouncementWidget extends Widget 
{
    
    protected static string $view = 'filament.widgets.admin-announcement-widget';

     public ?array $formData = [];

    protected int|string|array $columnSpan = [
        'md' => 12,
        'lg' => 6,
        'xl' => 6,
    ];

    public $announcement;

    public function mount(): void
    {
        $this->announcement = AdminAnnouncement::first();
    }


}
