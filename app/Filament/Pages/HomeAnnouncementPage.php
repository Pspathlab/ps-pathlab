<?php

namespace App\Filament\Pages;

use App\Models\HomeAnnouncement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\CheckboxList;

class HomeAnnouncementPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';
    protected static ?string $title = 'Home Announcement';
    protected static string $view = 'filament.pages.home-announcement-page';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $record = \App\Models\HomeAnnouncement::firstOrNew(['id' => 1]);
        return auth()->user()->can('view', $record);
    }

    public function mount(): void
    {
        $record = HomeAnnouncement::firstOrCreate(['id' => 1]);
        $this->authorize('view', $record);
        $this->form->fill($record->toArray());
    }

    public function form(Form $form): Form
    {
        $record = HomeAnnouncement::firstOrCreate(['id' => 1]);
        $canUpdate = auth()->user()->can('update', $record);

        return $form
            ->disabled(! $canUpdate)
            ->schema([
                Forms\Components\Section::make('General Settings')
                    ->schema([
                        Forms\Components\Toggle::make('display_popup')
                            ->label('Display Popup on Website')
                            ->helperText('Enable or disable the popup box on the frontend.')
                            ->default(true),

                        Forms\Components\TextInput::make('title')
                            ->label('Popup Title / Heading')
                            ->placeholder('e.g., Need Help Booking a Lab Test? Drop your details Here.')
                            ->maxLength(255)
                            ->required(),
                    ]),

                Forms\Components\Section::make('Popup Action Type')
                    ->description('Select whether you want to display an interactive Query Form or a Custom Link / Banner.')
                    ->schema([
                        Forms\Components\Radio::make('display_query_form')
                            ->label('Choose Action Type')
                            ->boolean()
                            ->options([
                                true => 'Query Form (Collect Leads / Enquiries)',
                                false => 'Button / Link Redirect (Redirect to URL)',
                            ])
                            ->descriptions([
                                true => 'Shows an interactive enquiry form in the popup to collect user inquiries directly.',
                                false => 'Shows a promotional message or banner with a link button redirecting to a page.',
                            ])
                            ->default(true)
                            ->live(),
                    ]),

                Forms\Components\Section::make('Query Form Configuration')
                    ->description('Select which input fields should appear in the enquiry form.')
                    ->schema([
                        Forms\Components\CheckboxList::make('query_form_fields')
                            ->label('Form Fields to Show')
                            ->options([
                                'name' => 'Name',
                                'phone' => 'Phone',
                                'email' => 'Email',
                                'message' => 'Message',
                            ])
                            ->columns(2)
                            ->default(['name', 'phone', 'email', 'message'])
                            ->helperText('Select the fields users should fill in the popup form.'),
                    ])
                    ->visible(fn ($get) => (bool) $get('display_query_form')),

                Forms\Components\Section::make('Link & Content Configuration')
                    ->description('Configure the redirect link, button name, and banner or message.')
                    ->schema([
                        Forms\Components\Toggle::make('display_image')
                            ->label('Show Image Banner Instead of Text Message')
                            ->live(),

                        Forms\Components\Textarea::make('announcement_message')
                            ->label('Announcement Text Message')
                            ->rows(3)
                            ->placeholder('Enter announcement description or offer details...')
                            ->visible(fn ($get) => !$get('display_image')),

                        FileUpload::make('announcement_image')
                            ->label('Announcement Banner Image')
                            ->image()
                            ->directory('announcements')
                            ->visible(fn ($get) => (bool) $get('display_image')),

                        Forms\Components\TextInput::make('button_name')
                            ->label('Button Text / Name')
                            ->placeholder('e.g., Book Now, View Offer, Learn More')
                            ->maxLength(255)
                            ->visible(fn ($get) => !$get('display_image')),

                        Forms\Components\TextInput::make('link')
                            ->label('Destination Link / URL')
                            ->placeholder('https://www.example.com/packages')
                            ->helperText('The webpage link opened when the button or banner image is clicked.')
                            ->maxLength(255),
                    ])
                    ->visible(fn ($get) => !(bool) $get('display_query_form')),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $record = HomeAnnouncement::firstOrCreate(['id' => 1]);
        //  Check update permission
        $this->authorize('update', $record);
    	$this->isSaving = true;
        HomeAnnouncement::updateOrCreate(
            ['id' => 1],
            $this->form->getState()
        );

        Notification::make()
	    ->title('Saved successfully.')
	    ->success()
	    ->send();
    }

    protected function getFormActions(): array
{
    $record = HomeAnnouncement::firstOrCreate(['id' => 1]);
    if (! auth()->user()->can('update', $record)) {
            return [];
        }
    return [
        Action::make('save')
            ->label(fn () => $this->isSaving ? 'Saving...' : 'Save')
            ->action(fn () => $this->save()) // ✅ Use closure to trigger Livewire
            ->extraAttributes([
                'wire:target' => 'save',           // 🔄 Targets the save() method
                'wire:loading.attr' => 'disabled', // 🚫 Prevent double click
            ])
            ->loadingIndicator()                  // ✅ Show loading spinner
            ->loadingIndicatorPosition('before')  // 🌀 Position spinner before text
            ->color('primary'),
    ];
}

}
