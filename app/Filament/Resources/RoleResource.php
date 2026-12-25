<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TagsColumn;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class RoleResource extends Resource
{
   // protected static ?string $model = Role::class;
    protected static ?string $model = \App\Models\Role::class;
   
    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';
    protected static ?string $navigationLabel = 'Roles';
    protected static ?string $navigationGroup = 'User Management';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }
        public static function form(Form $form): Form
        {
            return $form
                ->schema([
                    TextInput::make('name')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('permissions')
                        ->label('Permissions')
                        ->multiple()
                        ->relationship('permissions', 'name') // this is important
                        ->preload()
                        ->searchable()
                        ->required(),
                ]);
        }

        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    Tables\Columns\TextColumn::make('name')
                    ->label('Role Name')
                    ->searchable()
                    ->sortable(),

                TagsColumn::make('permissions.name')
                    ->label('Permissions')
                    ->limit(3) // Optional: limits how many tags are shown
                    ->separator(', '), // Optional: how tags are separated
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
                'index' => Pages\ListRoles::route('/'),
                'create' => Pages\CreateRole::route('/create'),
                'edit' => Pages\EditRole::route('/{record}/edit'),
            ];
        }
    }
