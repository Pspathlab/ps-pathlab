<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LabPrintSettingResource\Pages;
use App\Filament\Resources\LabPrintSettingResource\RelationManagers;
use App\Models\LabPrintSetting;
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

class LabPrintSettingResource extends Resource
{
    protected static ?string $model = LabPrintSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Offline Print Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('lab_id')
                    ->label('Select Lab')
                    ->relationship('lab', 'name')
                    ->required(),

                FileUpload::make('header_logo')
                    ->label('Header Image')
                    ->image()
                    ->imageEditor()  
                    ->directory('header-logo'),

                FileUpload::make('footer_logo')
                    ->label('Footer Image')
                    ->image()
                    ->imageEditor()  
                    ->directory('footer-logo'),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => Pages\ListLabPrintSettings::route('/'),
            'create' => Pages\CreateLabPrintSetting::route('/create'),
            'edit' => Pages\EditLabPrintSetting::route('/{record}/edit'),
        ];
    }
}
