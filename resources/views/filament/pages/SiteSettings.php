<?php

namespace App\Filament\Pages;


use Filament\Pages\Page;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;

class SiteSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $title = 'Site Settings';
    protected static ?string $navigationLabel = 'Site Settings';
    protected static string $view = 'filament.pages.site-settings';
    protected static ?int $navigationSort = 1;
    public array $data = [];

    public static function canAccess(): bool
    {
        $record = \App\Models\Setting::firstOrCreate(['id' => 1]);
        return auth()->user()->can('view', $record);
    }
    public function mount(): void
    { 
        $record = $this->getData();
        $this->authorize('view', $record);
        $this->data = $record->toArray();
        $this->data = $this->getData()->toArray();
    }

    public function form(Form $form): Form
    { 
        $record = Setting::firstOrCreate(['id' => 1]);
        $canUpdate = auth()->user()->can('update', $record);     
        return $form
            ->disabled(! $canUpdate) //  Makes form read-only if no update permission
            ->schema([
                Tabs::make('Settings')->tabs([
                    Tabs\Tab::make('General')->schema([
                        TextInput::make('site_name')->required(),
                        TextInput::make('search_distance'),
                        TextInput::make('primary_phone'),
                        TextInput::make('alt_phone'),
                        TextInput::make('website_email'),
                        TextInput::make('booking_form_email'),
                        TextInput::make('contact_form_email'),
                        Textarea::make('business_address'),
                        Textarea::make('copyright'),
                        Textarea::make('footer_about'),
                    ]),
                    Tabs\Tab::make('Social')->schema([
                        TextInput::make('facebook_url'),
                        TextInput::make('twitter_url'),
                        TextInput::make('linkedin_url'),
                        TextInput::make('instagram_url'),
                        TextInput::make('youtube_url'),
                        TextInput::make('google_plus_url'),
                        TextInput::make('pinterest_url'),
                    ]),
                    Tabs\Tab::make('SEO')->schema([
                        TextInput::make('meta_title'),
                        TextInput::make('meta_keyword'),
                        Textarea::make('meta_description'),
                        Textarea::make('extra_meta'),
                    ]),
                
                ])
                 ->statePath('data')
            ]);

    }   

    public function save(): void
    {
        $record = $this->getData();
        $this->authorize('update', $record);
        $record->update($this->data);
        
       $this->getData()->update($this->data); // ✅ Use array directly

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }

    protected function getData(): Setting
    {
        return Setting::firstOrCreate(['id' => 1]);
    }
}
