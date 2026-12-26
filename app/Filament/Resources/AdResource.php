<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdResource\Pages;
use App\Filament\Resources\AdResource\RelationManagers;
use App\Models\Ad;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload; 
use Filament\Forms\Components\TextInput;

class AdResource extends Resource
{
    protected static ?string $model = Ad::class;

    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Online Print Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('lab_id')
                    ->label('Select Lab')
                    ->relationship('lab', 'name')
                    ->required(),

                Forms\Components\TextInput::make('title')->required(),

                Forms\Components\FileUpload::make('image_path')
                    ->label('Add Image')
                    ->directory('ads')
                    ->image()
                    ->required(),

                FileUpload::make('header_logo')
                    ->label('Header')
                    ->image()
                    ->imageEditor()  
                    ->directory('header-logo'),

                FileUpload::make('footer_logo')
                    ->label('Footer')
                    ->image()
                    ->imageEditor()  
                    ->directory('footer-logo'),

               
                Forms\Components\Toggle::make('is_active')->default(true),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('lab.name')->label('Lab Name')->sortable()->searchable(),
                Tables\Columns\ImageColumn::make('header_logo')->label('Header Image')->disk('public')->rounded(),
                Tables\Columns\ImageColumn::make('footer_logo')->label('Footer Image')->disk('public')->rounded(),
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
            'index' => Pages\ListAds::route('/'),
            'create' => Pages\CreateAd::route('/create'),
            'edit' => Pages\EditAd::route('/{record}/edit'),
        ];
    }
}
