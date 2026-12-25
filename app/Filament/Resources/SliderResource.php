<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Filament\Resources\SliderResource\RelationManagers;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->maxLength(200),

                Forms\Components\FileUpload::make('image')
                    ->label('Slider Image')
                    ->hint('Image size must be 1500×300 px only.')
                    ->disk('public')
                    ->image()
                    ->directory('sliders')
                    ->required(),

                Forms\Components\TextInput::make('image_link')
                    ->label('Image Link (optional)')
                    ->url()
                    ->nullable(),

                Forms\Components\Select::make('page')
                    ->label('Where to Display?')
                    ->options([
                        'home' => 'Home Page',
                        'gallery' => 'Gallery Slider',
                        'packages' => 'Packages Page',
                        'tests' => 'Tests Page',
                    ])
                    ->required(),

                Forms\Components\Toggle::make('show_query_form')
                    ->label('Show Query Form?')
                    ->reactive(),

                Forms\Components\Fieldset::make('Query Form Fields')
                    ->visible(fn ($get) => $get('show_query_form') === true)
                    ->schema([
                        Forms\Components\Toggle::make('form_name')
                            ->label('Show Name Field'),

                        Forms\Components\Toggle::make('form_email')
                            ->label('Show Email Field'),

                        Forms\Components\Toggle::make('form_phone')
                            ->label('Show Phone Field'),

                        Forms\Components\Toggle::make('form_message')
                            ->label('Show Message Field'),
                    ]),

                  Forms\Components\Toggle::make('status')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Image')->disk('public')->square(),

                Tables\Columns\TextColumn::make('title'),

                Tables\Columns\TextColumn::make('page')
                    ->badge(),

                Tables\Columns\IconColumn::make('status')
                    ->boolean(),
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
        
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
