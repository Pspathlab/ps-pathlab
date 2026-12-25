<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PatientResource\Pages;
use App\Helpers\CountryHelper;
use App\Models\Patient;
use App\Services\UhidService;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Appointments';

    protected static ?string $navigationLabel = 'Patients';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('uhid')
                    ->label('UHID')
                    ->disabled()
                    ->default(fn () => UhidService::generate()),

                Forms\Components\Select::make('title')
                    ->options([
                        'Mr.' => 'Mr.',
                        'Mr' => 'Mr',
                        'Mrs.' => 'Mrs.',
                        'Mrs' => 'Mrs',
                        'Ms.' => 'Ms.',
                        'Ms' => 'Ms',
                        'Miss' => 'Miss',
                        'Baby' => 'Baby',
                        'Master' => 'Master',
                        'Dr.' => 'Dr.',
                        'Dr' => 'Dr',
                    ])
                    ->native(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $map = [
                            'Mr.' => 'male',
                            'Mr' => 'male',
                            'Master' => 'male',
                            'Master of' => 'male',
                            'Mrs.' => 'female',
                            'Mrs' => 'female',
                            'Miss' => 'female',
                            'Ms.' => 'female',
                            'Ms' => 'female',
                            'Baby' => 'female',
                            'Baby of' => 'female',
                        ];

                        if (isset($map[$state])) {
                            $set('gender', $map[$state]);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('first_name')
                    ->required(),

                Forms\Components\TextInput::make('middle_name'),

                Forms\Components\TextInput::make('last_name')
                    ->required(),

                Forms\Components\DatePicker::make('dob')
                    ->label('Date of Birth')
                    ->live(onBlur: true)
                    ->afterStateHydrated(function ($state, callable $set) {
                        if ($state) {
                            $dob = Carbon::parse($state);
                            $set('age', $dob->age);
                        }
                    })
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $dob = Carbon::parse($state);
                            $set('age', $dob->age);
                        } else {
                            $set('age', null);
                        }
                    })
                    ->required(),

                Forms\Components\TextInput::make('age')
                    ->label('Age')
                    ->disabled()
                    ->dehydrated(true)
                    ->required(),

                Forms\Components\Select::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ])
                    ->native(false)
                    ->live()
                    ->required(),

                Forms\Components\TextInput::make('mobile')
                    ->tel()
                    ->required(),

                Forms\Components\TextInput::make('alternate_mobile')
                    ->tel(),

                Forms\Components\TextInput::make('email'),

                Forms\Components\Select::make('country')
                    ->options(CountryHelper::list())
                    ->default('India')
                    ->searchable(),

                Forms\Components\TextInput::make('state')->nullable(),

                Forms\Components\TextInput::make('city')->nullable(),

                Forms\Components\TextInput::make('pin_code'),

                Forms\Components\Textarea::make('full_address')
                    ->rows(2),
            ]);
    }

    // public static function table(Table $table): Table
    // {
    //     return $table
    //         ->columns([
    //             Tables\Columns\TextColumn::make('uhid')->label('UHID')->searchable(),
    //             Tables\Columns\TextColumn::make('full_name')
    //                 ->label('Full Name')
    //                 ->sortable()
    //                 ->searchable()
    //                 ->getStateUsing(function ($record) {
    //                     return $record->first_name . ' '.$record->middle_name.' ' . $record->last_name;
    //                 }),
    //             Tables\Columns\TextColumn::make('mobile')->searchable(),
    //             Tables\Columns\TextColumn::make('age'),
    //             Tables\Columns\TextColumn::make('gender'),
    //             Tables\Columns\TextColumn::make('creator.name')
    //                 ->label('Created By')
    //                 ->searchable()
    //                 ->sortable(),
    //             Tables\Columns\TextColumn::make('updater.name')
    //                 ->label('Updated By')
    //                 ->sortable()
    //                 ->searchable(),
    //         ])
    //         ->filters([])
    //         ->actions([
    //             Tables\Actions\EditAction::make(),
    //             Tables\Actions\DeleteAction::make(),
    //         ])
    //         ->bulkActions([
    //             Tables\Actions\DeleteBulkAction::make(),
    //         ]);
    // }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uhid')->label('UHID')->searchable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Full Name')
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function ($q) use ($search) {
                            $q->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    })
                    ->getStateUsing(function ($record) {
                        return trim($record->first_name.' '.$record->middle_name.' '.$record->last_name);
                    }),
                Tables\Columns\TextColumn::make('mobile')->searchable(),
                Tables\Columns\TextColumn::make('age'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registered On')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Created By')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updater.name')
                    ->label('Updated By')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }

    /** 🚫 Disables create globally */
    public static function canCreate(): bool
    {
        return false;
    }
}
