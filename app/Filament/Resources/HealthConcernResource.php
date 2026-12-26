<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HealthConcernResource\Pages;
use App\Filament\Resources\HealthConcernResource\RelationManagers;
use App\Models\HealthConcern;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HealthConcernResource extends Resource
{
    protected static ?string $model = HealthConcern::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Health Concern Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('category')
                    ->label('Category')
                    ->options([
                        'Pathology' => 'Pathology',
                        'Radiology' => 'Radiology',
                    ])
                    ->default('Pathology')
                    ->native(false)
                    ->required(),
                Forms\Components\FileUpload::make('image')
                    ->label('Icon / Image')
                    ->image()
                    ->directory('health_concerns')
                    ->nullable(),
                Forms\Components\Toggle::make('status')
                    ->label('Status')
                    ->default(true),
                Forms\Components\Select::make('tests')
                    ->multiple()
                    ->relationship('tests', 'test_name')
                    ->preload()
                    ->searchable()
                    ->label('Associated Tests'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Concern Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Pathology' => 'primary',
                        'Radiology' => 'warning',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Status'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Category')
                    ->options([
                        'Pathology' => 'Pathology',
                        'Radiology' => 'Radiology',
                    ]),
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
            'index' => Pages\ListHealthConcerns::route('/'),
            'create' => Pages\CreateHealthConcern::route('/create'),
            'edit' => Pages\EditHealthConcern::route('/{record}/edit'),
        ];
    }
}
