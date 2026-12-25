<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LabResource\Pages;
use App\Filament\Resources\LabResource\RelationManagers;
use App\Models\Lab;
use App\Models\State;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Str;
use Z3d0x\FilamentRatingField\Forms\Components\Rating;
use Filament\Forms\Components\TimePicker;
use Illuminate\Validation\Rule;


class LabResource extends Resource
{
    protected static ?string $model = Lab::class;
    protected static ?string $navigationLabel = 'Lab Name Mapping And Edit';   //  sidebar name
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationGroup = 'Our Business Partner';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Tabs::make('Lab Details')
                ->tabs([
                    Tab::make('Lab Registration')
                        ->schema([
                           TextInput::make('name')
                            ->label('Lab Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($state, callable $set) =>
                                $set('url', $state ? Str::slug($state) : '')
                            )
                            ->maxLength(255)
                            ->rules([
                            fn ($record) => Rule::unique('labs', 'name')->ignore($record?->id),
                             ]),
                        TextInput::make('url')
                            ->label('Lab URL')
                            ->required()
                            ->readOnly()
                            ->maxLength(255)
                            ->helperText('This URL is auto-generated and read-only.')
                            ->extraAttributes([
                                'style' => 'cursor: not-allowed;',
                                'title' => 'Auto-generated. This field is read-only.',
                            ]),
                            TextInput::make('website_link')->url(),
                            TextInput::make('office_email')->email(),
                            TextInput::make('office_phone'),
                            TextInput::make('contact_person'),
                            TextInput::make('contact_person_number'),
                            TextInput::make('cc_emails')->label('CC Emails'),
                            TextInput::make('bcc_emails')->label('BCC Emails'),
                            Toggle::make('ambulance_service')->label('Ambulance Service'),
                            Select::make('state')
                                ->label('State')
                                ->multiple()
                                ->searchable()
                                ->reactive()
                                ->options(fn () => State::where('status', 1)->pluck('name', 'name')->toArray())
                                ->afterStateUpdated(function (callable $set, callable $get) {
                                    // Remove cities not matching current states
                                    $selectedStates = $get('state') ?? [];

                                    $stateIds = State::whereIn('name', $selectedStates)->pluck('id');

                                    $validCityNames = City::whereIn('state_id', $stateIds)->pluck('name')->toArray();

                                    $currentCities = $get('city') ?? [];
                                    $filteredCities = array_values(array_intersect($currentCities, $validCityNames));

                                    $set('city', $filteredCities);
                                })
                                ->dehydrateStateUsing(fn ($state) => is_array($state) ? implode(',', $state) : $state)
                                ->formatStateUsing(fn ($state) => is_string($state) ? explode(',', $state) : $state),

                            Select::make('city')
                                ->label('City')
                                ->multiple()
                                ->searchable()
                                ->reactive()
                                ->options(function (callable $get) {
                                    $selectedStates = $get('state');

                                    if (empty($selectedStates)) return [];

                                    $stateIds = State::whereIn('name', $selectedStates)->pluck('id');

                                    return City::whereIn('state_id', $stateIds)
                                               ->where('status', 1)
                                               ->pluck('name', 'name')
                                               ->toArray();
                                })
                                ->disabled(fn (callable $get) => empty($get('state')))
                                ->loadingMessage('Loading cities...')
                                ->dehydrateStateUsing(fn ($state) => is_array($state) ? implode(',', $state) : $state)
                                ->formatStateUsing(fn ($state) => is_string($state) ? explode(',', $state) : $state),




                            TextInput::make('pincode'),
                            TextInput::make('address'),
                            TextInput::make('lab_services'),
                            Repeater::make('labTimings')
                                ->relationship('labTimings', modifyQueryUsing: fn ($query) =>
                                    $query->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
                                )
                                ->label('Lab Timings')
                                ->disableItemCreation()
                                ->disableItemDeletion()
                                ->itemLabel(fn (array $state): ?string => $state['day'] ?? 'Day')
                                ->collapsible()
                                ->columns(1)
                                ->schema([
                                    TextInput::make('day')
                                        ->readOnly()
                                        ->columnSpan(1),
                                    Toggle::make('closed')
                                        ->label('Closed')
                                        ->reactive()
                                        ->columnSpan(1),

                                    // Nested Repeater for multiple time slots per day
                                    Repeater::make('slots')
                                        ->label('Time Slots')
                                        ->createItemButtonLabel('Add Time Slot')
                                        ->defaultItems(1)
                                        ->collapsible()
                                        ->columns(4)
                                        ->hidden(fn ($get) => $get('closed'))
                                        ->schema([
                                            TimePicker::make('open')
                                                ->label('Opens At')
                                                ->required()
                                                ->seconds(false)
                                                ->columnSpan(1),

                                            TimePicker::make('close')
                                                ->label('Closes At')
                                                ->required()
                                                ->seconds(false)
                                                ->columnSpan(1),

                                            TimePicker::make('ultrasound_open')
                                                ->label('Ultrasound Start Time')
                                                ->seconds(false)
                                                ->columnSpan(1),

                                            TimePicker::make('ultrasound_close')
                                                ->label('Ultrasound End Time')
                                                ->seconds(false)
                                                ->columnSpan(1),
                                        ]),
                            ])
                            ->default([
                                ['day' => 'Monday', 'closed' => false, 'slots' => [['open' => '09:00', 'close' => '17:00']]],
                                ['day' => 'Tuesday', 'closed' => false, 'slots' => [['open' => '09:00', 'close' => '17:00']]],
                                ['day' => 'Wednesday', 'closed' => false, 'slots' => [['open' => '09:00', 'close' => '17:00']]],
                                ['day' => 'Thursday', 'closed' => false, 'slots' => [['open' => '09:00', 'close' => '17:00']]],
                                ['day' => 'Friday', 'closed' => false, 'slots' => [['open' => '09:00', 'close' => '17:00']]],
                                ['day' => 'Saturday', 'closed' => false, 'slots' => [['open' => '9:00', 'close' => '17:00']]],
                                ['day' => 'Sunday', 'closed' => true, 'slots' => []],
                            ]),


                            Select::make('payment_mode')
                                ->options([
                                    'cash' => 'Cash',
                                    'online' => 'Online',
                                    'both' => 'Both',
                                ]),
                            Textarea::make('description'),
                            Textarea::make('trust_matter'),
                            FileUpload::make('lab_certificate')
                                ->label('Lab certificate/document')
                                ->multiple()
                                ->image()
                                ->imageEditor()
                                ->directory('lab/certificates'),
                            FileUpload::make('logo')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('lab/logo'),

                            FileUpload::make('lab_photo')
                                    ->multiple()
                                    ->image()
                                    ->imageEditor()
                                    ->directory('lab/photo'),
                        ]),

                            Tab::make('Landing Page Info')
                            ->schema([
                                TextInput::make('location'),
                                CheckboxList::make('landing_certifications')
                                    ->options([
                                        'NABL' => 'NABL',
                                        'NABH' => 'NABH',
                                        'CAP' => 'CAP',
                                        'ISO/IEC 27001' => 'ISO/IEC 27001',
                                        'ISO 9001' => 'ISO 9001',
                                    ]),
                            TextInput::make('center_phone_number'),
                            Toggle::make('home_collection_facility')
                                ->label('Home Collection Facility')
                                ->reactive(), 

                            TextInput::make('home_collection_charges')
                                ->label('Home Collection Charges')
                                ->visible(fn ($get) => $get('home_collection_facility')),

                            TextInput::make('home_collection_number')
                                ->label('Home Collection Number')
                                ->visible(fn ($get) => $get('home_collection_facility')),

                            TextInput::make('home_collection_timing')
                                ->label('Home Collection Timing')
                                ->visible(fn ($get) => $get('home_collection_facility')),

                            TextInput::make('home_collection_sunday_timing')
                                ->label('Home Collection Sunday Timing')
                                ->visible(fn ($get) => $get('home_collection_facility')),

                            RichEditor::make('about_us'),
                            Select::make('our_branches')
    ->label('Our Branches')
    ->multiple()
    ->searchable()
    ->preload()
    ->options(
        \App\Models\Lab::where('status', 1)->pluck('name', 'id')->toArray()
    )
    ->dehydrateStateUsing(fn ($state) => is_array($state) ? implode(',', $state) : $state)
    ->formatStateUsing(fn ($state) => is_string($state) ? explode(',', $state) : $state),


                            CheckboxList::make('services')
                                ->options([
                                    'Laboratory' =>'Laboratory',
                                    'MRI' => 'MRI',
                                    'CT Scan' => 'CT Scan',
                                    'PET CT Scan' => 'PET CT Scan',
                                    'Ultrasound & Doppler' => 'Ultrasound & Doppler',
                                    'X-Ray' => 'X-Ray',
                                    'Mammography' => 'Mammography',
                                    'DEXA Scan' => 'DEXA Scan',
                                    'Nuclear Medicine' => 'Nuclear Medicine',
                                    'Cardiology Test' => 'Cardiology Test',
                                    'Neurology Test' => 'Neurology Test',
                                    'Dental' =>  'Dental'
                                ]),

                            CheckboxList::make('facility')
                                ->options([
                                    'Washroom' => 'Washroom',
                                    'Waiting Area' => 'Waiting Area',
                                    'Cafeteria' => 'Cafeteria',
                                    'Mobile Charging Station' => 'Mobile Charging Station',
                                    'Changing Room' => 'Changing Room',
                                    'Rest Room' => 'Rest Room',
                                ]),

                            CheckboxList::make('payment_modes')
                                ->options([
                                    'Credit/Debit Cards' => 'Credit/Debit Cards',
                                    'Cash' => 'Cash',
                                    'Paytm' => 'Paytm',
                                    'PhonePe' => 'PhonePe',
                                    'UPI' => 'UPI',
                                ]),
                            Textarea::make('navigation')
                                ->label('Google Map Embed Code')
                                ->rows(5)
                                ->required(false)
                                ->helperText('Paste your iframe embed code or map URL'),
                            Repeater::make('extra_description')
                                ->schema([
                                    TextInput::make('title'),
                                    TextInput::make('link')->url(),
                                ])
                                ->collapsible()
                                ->columnSpanFull(),
                        ]),
                ])
            ])
             ->columns(1) // Optional: use columns if needed
            ->inlineLabel(false) // Optional: adjust label position
            ->columns([
                'sm' => 1,
                'md' => 1,
                'lg' => 1,
                'xl' => 1,
                '2xl' => 1,
            ])
            ->statePath('data');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label('Lab Name')
                ->searchable()
                ->sortable(),

            ToggleColumn::make('status')
                ->label('Status')
                ->onColor('success')
                ->offColor('danger')
                ->sortable(),

            ToggleColumn::make('booking_status')
                ->label('Customer Booking')
                ->onColor('success')
                ->offColor('danger')
                ->sortable(),

            TextColumn::make('created_at')
                ->label('Created')
                ->dateTime('d M Y'),

            TextColumn::make('updated_at')
            ->label('Updated At')
            ->dateTime('d M Y'),

            TextColumn::make('creator.name')
            ->label('Created By')
            ->default('—'),

            TextColumn::make('updater.name')
            ->label('Updated By')
            ->default('—'),


            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('open_lab_url')
                ->label('') // No text label, only icon
                ->icon('heroicon-o-link') // Use any Heroicon icon you like
                ->tooltip('Open Lab Page')
                ->url(fn ($record) =>  $record->url)
                ->openUrlInNewTab()
                ->visible(fn ($record) => filled($record->url)),

                Tables\Actions\ViewAction::make()
                ->modalHeading('Lab Details')
                ->modalSubheading(fn (Lab $record) => 'Viewing details for ' . $record->name)
                ->form([
                    TextInput::make('name')->disabled(),
                    TextInput::make('website_link')->url(),
                    TextInput::make('office_email')->disabled(),
                    TextInput::make('office_phone')->disabled(),
                    TextInput::make('state')->disabled(),
                    TextInput::make('city')->disabled(),
                    TextInput::make('pincode')->disabled(),
                    TextInput::make('address')->disabled(),
                    Textarea::make('description')->disabled(),
                    TextInput::make('office_email')->disabled(),
                    TextInput::make('office_phone')->disabled(),
                    TextInput::make('contact_person')->disabled(),
                    TextInput::make('contact_person_number')->disabled(),
                    Toggle::make('ambulance_service')->disabled(),
                ]),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLabs::route('/'),
            'create' => Pages\CreateLab::route('/create'),
            'edit' => Pages\EditLab::route('/{record}/edit'),
        ];
    }
}
