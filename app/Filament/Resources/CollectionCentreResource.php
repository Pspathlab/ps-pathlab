<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CollectionCentreResource\Pages;
use App\Filament\Resources\CollectionCentreResource\RelationManagers;
use App\Models\CollectionCentre;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\{ Section, TextInput, Textarea, Select, DatePicker, FileUpload, Placeholder, CheckboxList };
use Illuminate\Support\Str;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;

class CollectionCentreResource extends Resource
{
    protected static ?string $model = CollectionCentre::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Booking Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Basic Information')->schema([
                TextInput::make('centre_name')->required()->maxLength(255),
                TextInput::make('centre_code')
                    ->label('Centre Code')
                    ->default(function () {
                        $last = \App\Models\CollectionCentre::orderByDesc('id')->first();
                        $nextNumber = $last ? ((int) str_replace('COC', '', $last->centre_code)) + 1 : 1;
                        return 'COC' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    })
                    ->readonly(),
                Select::make('labs')
                    ->label('Select Labs')
                    ->options(\App\Models\Lab::pluck('name', 'id')->toArray()) // All labs from labs table
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('owner_name')->required(),
                TextInput::make('contact_person'),
                TextInput::make('mobile_number')->required(),
                TextInput::make('alternate_number'),
                TextInput::make('email')->email(),
                Textarea::make('address')->required(),
                TextInput::make('city')->required(),
                TextInput::make('state')->required(),
                TextInput::make('pincode')->required(),
                TextInput::make('gst_no')->regex('/^[0-9A-Z]{15}$/', 'GST must be 15 characters (A-Z,0-9).')
                    ->helperText('Enter 15-digit GST number in uppercase (A-Z, 0-9).'),
                TextInput::make('license_no'),
            ])->columns(2),

            Section::make('Documents')->schema([
                FileUpload::make('agreement_copy'),
                FileUpload::make('aadhaar_card')->required(),
                FileUpload::make('pan_card')->required(),
                FileUpload::make('centre_photo')->multiple()->image(),
                FileUpload::make('license_copy'),
            ])->columns(2),

            Section::make('Bank Details')->schema([
                TextInput::make('bank_name'),
                TextInput::make('account_no'),
                TextInput::make('ifsc_code'),
            ])->columns(3),

            Section::make('Other Info')->schema([
                TextInput::make('google_map_link'),
           Repeater::make('opening_hours')
    ->label('Opening Hours')
    ->default(fn() => collect([
        ['day' => 'monday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'tuesday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'wednesday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'thursday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'friday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'saturday', 'is_closed' => false, 'open_time' => '09:00', 'close_time' => '18:00'],
        ['day' => 'sunday', 'is_closed' => true, 'open_time' => '09:00', 'close_time' => '18:00'],
    ])->toArray())
    ->schema([
        Select::make('day')
            ->options([
                'monday' => 'Monday',
                'tuesday' => 'Tuesday',
                'wednesday' => 'Wednesday',
                'thursday' => 'Thursday',
                'friday' => 'Friday',
                'saturday' => 'Saturday',
                'sunday' => 'Sunday',
            ])
            ->required()
            ->reactive(),

        Toggle::make('is_closed')
            ->label('Closed')
            ->default(false)
            ->reactive(),

        TimePicker::make('open_time')
            ->seconds(false)
            ->label('Opens At')
            ->visible(fn($get) => !$get('is_closed')),

        TimePicker::make('close_time')
            ->seconds(false)
            ->label('Closes At')
            ->visible(fn($get) => !$get('is_closed')),
    ])
    ->columns(4)
    ->reorderable(false)
    ->collapsible()
    ->createItemButtonLabel('Add Day'),

                CheckboxList::make('available_services')
                    ->options([
                        'lab_visit' => 'Lab Visit',
                        'home_sample' => 'Home Sample Collection',
                    ]),
                FileUpload::make('logo')->label('Centre Photo/Logo'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('centre_name')->searchable(),
            TextColumn::make('centre_code'),
            TextColumn::make('owner_name'),
            TextColumn::make('mobile_number'),
            TextColumn::make('city'),
            TextColumn::make('state'),
            ToggleColumn::make('status')->label('Active'),
            Tables\Columns\TextColumn::make('creator.name')
                ->label('Created By')
                ->sortable()
                ->searchable(),
            ])
            ->filters([])
            ->actions([
                //Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
             ]);

    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
         // Auto-fill Centre Code if not set
        if (empty($data['centre_code'])) {
            $data['centre_code'] = 'COC' . str_pad(CollectionCentre::max('id') + 1, 3, '0', STR_PAD_LEFT);
        }
        return $data;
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
            'index' => Pages\ListCollectionCentres::route('/'),
            'create' => Pages\CreateCollectionCentre::route('/create'),
            'edit' => Pages\EditCollectionCentre::route('/{record}/edit'),
        ];
    }
}
