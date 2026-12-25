<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandingSettingResource\Pages;
use App\Filament\Resources\BrandingSettingResource\RelationManagers;
use App\Models\BrandingSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;

class BrandingSettingResource extends Resource
{
    protected static ?string $model = BrandingSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
           ->schema([
                FileUpload::make('site_logo')
                    ->label('Site Logo')
                    ->image()
                    ->directory('settings/logo')
                    ->preserveFilenames()
                    ->imagePreviewHeight('150')
                    ->getUploadedFileNameForStorageUsing(
                        fn($file) => time() . '-' . $file->getClientOriginalName()
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('site_logo')->label('Logo')->size(60),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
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
            'index' => Pages\ListBrandingSettings::route('/'),
            'edit' => Pages\EditBrandingSetting::route('/{record}/edit'),
        ];
    }
}
