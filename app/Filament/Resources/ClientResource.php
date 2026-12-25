<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Models\Client;
use App\Services\ClientCodeService;
use Filament\Forms;
use Filament\Forms\Components\{Section, TextInput, Select, FileUpload, Textarea, DatePicker};
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\ToggleColumn;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Booking Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
                        Section::make('Basic Information')->schema([
                TextInput::make('client_name')
                    ->required()
                    ->maxLength(150),

                TextInput::make('contact_person')
                    ->required()
                    ->maxLength(150),

                TextInput::make('mobile_no')
                    ->required()
                    ->numeric()
                    ->length(10)
                    ->unique(ignoreRecord: true),

                TextInput::make('alternate_mobile_no')
                    ->numeric()
                    ->length(10)
                    ->nullable(),

                TextInput::make('email')
                    ->required()
                    ->email()
                    ->unique(ignoreRecord: true),

                Textarea::make('address')
                    ->required(),

                TextInput::make('city')
                    ->required(),

                TextInput::make('state')
                    ->required(),

                TextInput::make('pincode')
                    ->required()
                    ->numeric()
                    ->length(6),
            ])->columns(2),

            Section::make('Business Details')->schema([
                TextInput::make('client_code')
                    ->default(fn () => \App\Services\ClientCodeService::generate())
                    ->disabled()
                    ->dehydrated(),

                TextInput::make('centre_name'),

                Select::make('centre_type')->options([
                    'Hospital' => 'Hospital',
                    'Diagnostic Centre' => 'Diagnostic Centre',
                    'Collection Centre' => 'Collection Centre',
                    'Clinic' => 'Clinic',
                    'Pharmacy' => 'Pharmacy',
                    'Health Care Adviser' => 'Health Care Adviser',
                    'Doctor' => 'Doctor',
                    'Marketing' => 'Marketing',
                ]),

                TextInput::make('gst_no')
                    ->nullable()
                    ->regex('/^[0-9A-Z]{15}$/', 'GST must be 15 characters (A-Z,0-9).')
                    ->helperText('Enter 15-digit GST number in uppercase (A-Z, 0-9).'),

                TextInput::make('pan_no')
                    ->required()
                    ->regex('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', 'Invalid PAN format (e.g. ABCDE1234F).')
                    ->unique(ignoreRecord: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('pan_no', strtoupper($state)))
                    ->helperText('PAN must be in uppercase & 10 characters: 5 letters, 4 digits, 1 letter.'),

                TextInput::make('aadhaar_no')
                    ->required()
                    ->numeric()
                    ->length(12)
                    ->unique(ignoreRecord: true)
                    ->helperText('Enter 12-digit Aadhaar number.'), 
            ])->columns(2),

            Section::make('Uploads / Documents')->schema([
                FileUpload::make('agreement_copy')->acceptedFileTypes(['application/pdf','application/msword','image/*']),
                FileUpload::make('pan_card')->required()->acceptedFileTypes(['application/pdf','image/*']),
                FileUpload::make('aadhaar_card')->required()->acceptedFileTypes(['application/pdf','image/*']),
                FileUpload::make('centre_photos')->multiple()->image(),
                FileUpload::make('owner_photo')->image(),
                FileUpload::make('visiting_card')->image(),
            ]),

            Section::make('Financial Details')->schema([
                TextInput::make('bank_name'),
                TextInput::make('account_holder_name'),
                TextInput::make('account_no'),
                TextInput::make('ifsc_code'),
                TextInput::make('upi_id'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('client_code')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('client_name')->searchable(),
            Tables\Columns\TextColumn::make('contact_person')->searchable(),
            Tables\Columns\TextColumn::make('mobile_no')->searchable(),
            Tables\Columns\TextColumn::make('centre_type')->sortable()->searchable(),
            Tables\Columns\ToggleColumn::make('status')
                ->label('Active')
                ->sortable(),
            Tables\Columns\TextColumn::make('created_at')->date()->sortable(),
            Tables\Columns\TextColumn::make('creator.name')
                ->label('Created By')
                ->sortable()
                ->searchable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
