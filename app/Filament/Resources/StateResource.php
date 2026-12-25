<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StateResource\Pages;
use App\Filament\Resources\StateResource\RelationManagers;
use App\Models\State;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Str;



class StateResource extends Resource
{
    protected static ?string $model = State::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Master Setup';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('country_id')->relationship('country', 'name')->required(),
                TextInput::make('name')->label('State Name')->required()->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('url', Str::slug($state))),
                TextInput::make('code')->label('State Code'),
                TextInput::make('url')->label('State url')->disabled()->dehydrated(),
                Textarea::make('about')->label('About State'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country.name')->label('Country'),
                TextColumn::make('name')->label('State Name')->searchable()->sortable(),
                TextColumn::make('code')->label('State Code'),
                TextColumn::make('url')->label('State url')->copyable()->wrap(),
                ToggleColumn::make('status')->label('Status')->sortable()
                    ->onColor('success')->offColor('danger')
                    ->onIcon('heroicon-o-check')->offIcon('heroicon-o-x-mark'),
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
            'index' => Pages\ListStates::route('/'),
            'create' => Pages\CreateState::route('/create'),
            'edit' => Pages\EditState::route('/{record}/edit'),
        ];
    }
}
