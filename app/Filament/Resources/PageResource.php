<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                ->required()
                ->maxLength(250)
                ->live(onBlur: true) // triggers auto-fill
                ->afterStateUpdated(function ($state, callable $set) {
                    $set('slug', Str::slug($state));
                }),

            TextInput::make('slug')
                ->required()
                ->maxLength(250)
                ->unique(Page::class, 'slug', ignoreRecord: true),

            Forms\Components\Select::make('category')
                            ->label('Footer Category')
                            ->options([
                                'quick-link' => 'Quick Links',
                                'help' => 'Help',
                                'contact' => 'Contact',
                            ])
                            ->required(),

            RichEditor::make('description')
                ->label('Full Description'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('Page URL')->sortable()->searchable(),
                Tables\Columns\BadgeColumn::make('category')
                        ->colors([
                            'primary' => fn ($state) => in_array($state, ['quick-link', 'quick-links', 'website-features']),
                            'success' => 'help',
                            'warning' => 'contact',
                        ])
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'quick-link', 'quick-links', 'website-features' => 'Quick Links',
                            'help' => 'Help',
                            'contact' => 'Contact',
                            default => ucfirst($state),
                        }),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
