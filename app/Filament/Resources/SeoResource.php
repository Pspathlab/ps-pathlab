<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoResource\Pages;
use App\Models\Seo;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeoResource extends Resource
{
    protected static ?string $model = Seo::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'SEO Management';   //  sidebar name

    protected static ?string $pluralModelLabel = 'SEO Management';  //  page title

    protected static ?string $modelLabel = 'Seo Entry';             //  single record

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('target_url')
                    ->label('Target URL (e.g. /about, /contact)')
                // ->prefix('https://www.pspathlab.com/')
                    ->required(),

                TextInput::make('meta_title')->label('Meta Title'),
                TextInput::make('meta_keyword')->label('Meta Keyword'),
                Textarea::make('meta_description')->label('Meta Description'),
                TextInput::make('alt_tag')->label('Alt Tag'),
                Textarea::make('extra_meta')->label('Extra Meta'),
                Textarea::make('canonical_code')->label('Canonical Code'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('target_url')
                    ->label('Target URL')
                    ->limit(40)
                    ->searchable()
                    ->formatStateUsing(fn ($state) => str_replace('healthindialab.com', 'pspathlab.com', $state)),
                TextColumn::make('meta_title')->label('Meta Title')->limit(40)->searchable(),
                TextColumn::make('created_at')->dateTime('d M Y'),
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
            'index' => Pages\ListSeos::route('/'),
            'create' => Pages\CreateSeo::route('/create'),
            'edit' => Pages\EditSeo::route('/{record}/edit'),
        ];
    }
}
