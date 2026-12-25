<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Pages\CreateRecord;
use Filament\Pages\Page;
use Filament\Tables\Columns\TagsColumn;
use Filament\Forms\Components\MultiSelect;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Gate;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = ' Manage Admin Users';   //  sidebar name
    protected static ?string $navigationGroup = 'User Management';

    public static function canViewAny(): bool
    {
        return Gate::allows('view_any_user', User::class);
    }

    public static function canView($record): bool
    {
        return Gate::allows('view_user', $record);
    }

    public function create(User $user): bool
    {
        return $user->can('create_user');
    }

    public static function canEdit($record): bool
    {
        return Gate::allows('update_user', $record);
    }

    public static function canDelete($record): bool
    {
        return Gate::allows('delete_user', $record);
    }
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_user');
    }

    public static function form(Form $form): Form
        {
            return $form
                ->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->email()->required()->unique(ignorable: fn ($record) => $record),
                    TextInput::make('phone')->required()->label('Phone'),
                    DatePicker::make('dob')->required()->label('Date of Birth'),
                    DatePicker::make('joining_date')->required()->label('Joining Date'),
                    DateTimePicker::make('time_limit_for_data_update')->required()->label('Time Limit For Data Update '),
                    TextInput::make('password')
                        ->password()
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn (Page $livewire) => $livewire instanceof CreateRecord),
                    // Roles
                    Forms\Components\Select::make('roles')
                        ->label('Roles')
                        ->multiple()
                        ->relationship('roles', 'name')
                        ->preload()
                        ->required()
                        ->searchable(),
                ]);
        }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
               
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('Phone'),
                Tables\Columns\TextColumn::make('dob')->label('DOB')->date(),
                Tables\Columns\TextColumn::make('joining_date')->label('Joining Date')->date(),
                Tables\Columns\TextColumn::make('time_limit_for_data_update')->label('Time Limit For Data Update ')->dateTime(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                        Tables\Columns\TextColumn::make('created_at')
                            ->dateTime()
                            ->sortable()
                            ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TagsColumn::make('roles.name')
                    ->label('Roles'),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
