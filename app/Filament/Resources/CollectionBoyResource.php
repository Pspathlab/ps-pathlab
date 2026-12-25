<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CollectionBoyResource\Pages;
use App\Filament\Resources\CollectionBoyResource\RelationManagers;
use App\Models\CollectionBoy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\{ Section, TextInput, Textarea, Select, DatePicker, FileUpload, Placeholder };


class CollectionBoyResource extends Resource
{
    protected static ?string $model = CollectionBoy::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Booking Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Personal Information')->schema([
                TextInput::make('full_name')->required(),
                TextInput::make('father_name'),
                DatePicker::make('dob')->required(),
                Select::make('gender')->options(['Male' => 'Male', 'Female' => 'Female'])->required(),
                TextInput::make('contact_number')->required(),
                TextInput::make('alternate_number'),
                TextInput::make('email')->email(),
                Textarea::make('permanent_address'),
                Textarea::make('current_address'),
            ])->columns(2),

            Section::make('Identity & Verification')->schema([
               TextInput::make('pan_no')
                    ->required()
                    ->regex('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', 'Invalid PAN format (e.g. ABCDE1234F).')
                    ->unique(ignoreRecord: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('pan_no', strtoupper($state)))
                    ->helperText('PAN must be in uppercase & 10 characters: 5 letters, 4 digits, 1 letter.'),

                TextInput::make('aadhar_no')
                    ->required()
                    ->numeric()
                    ->length(12)
                    ->unique(ignoreRecord: true)
                    ->helperText('Enter 12-digit Aadhaar number.'), 
                TextInput::make('driving_license_no'),
                Select::make('police_verified')->options([1 => 'Yes', 0 => 'No'])->required(),
            ])->columns(2),

            Section::make('Upload Documents')->schema([
                FileUpload::make('aadhaar_card')->required(),
                FileUpload::make('pan_card')->required(),
                FileUpload::make('driving_license'),
                FileUpload::make('photo')->image(),
            ])->columns(2),

            Section::make('Employment Details')->schema([
                TextInput::make('employee_id')
                    ->label('Employee ID')
                    ->disabled()
                    ->dehydrated(false) // don’t overwrite DB
                    ->default(fn () => \App\Services\EmployeeIdService::generateNext()),
                DatePicker::make('joining_date'),
                TextInput::make('assigned_area'),
                TextInput::make('shift_timing'),
                TextInput::make('supervisor'),
            ])->columns(2),

            Section::make('Bank Details')->schema([
                TextInput::make('bank_name'),
                TextInput::make('account_holder_name'),
                TextInput::make('account_number'),
                TextInput::make('ifsc_code'),
            ])->columns(2),

            Section::make('Other Information')->schema([
                Select::make('vaccinated')->options([1 => 'Yes', 0 => 'No']),
                TextInput::make('experience'),
                Select::make('training_completed')->options([1 => 'Yes', 0 => 'No']),
            ])->columns(2),
        ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee_id')->searchable()->sortable(),
                TextColumn::make('full_name')->searchable(),
                TextColumn::make('contact_number')->searchable()->sortable(),
                TextColumn::make('assigned_area'),
                TextColumn::make('joining_date')->date(),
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


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCollectionBoys::route('/'),
            'create' => Pages\CreateCollectionBoy::route('/create'),
            'edit' => Pages\EditCollectionBoy::route('/{record}/edit'),
        ];
    }
}
