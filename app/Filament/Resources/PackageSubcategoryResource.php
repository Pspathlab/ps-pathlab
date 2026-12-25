<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageSubcategoryResource\Pages;
use App\Filament\Resources\PackageSubcategoryResource\RelationManagers;
use App\Models\PackageSubcategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PackageSubcategoryResource extends Resource
{
    protected static ?string $model = PackageSubcategory::class;

    protected static ?string $navigationGroup = 'Our Business Partner';
    protected static ?string $navigationLabel = 'Package Subcategories';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('package_category_id')
                            ->label('Package Category')
                            ->options(\App\Models\PackageCategory::pluck('category_name', 'id'))
                            ->required(),

                        Forms\Components\TextInput::make('name')
                            ->label('Subcategory Name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(PackageSubcategory::class, 'slug', ignoreRecord: true),

                        Forms\Components\FileUpload::make('icon')
                            ->label('Subcategory Icon/Image')
                            ->image()
                            ->directory('package-subcategories')
                            ->required(false),

                        Forms\Components\Toggle::make('status')
                            ->label('Active Status')
                            ->default(true),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\ImageColumn::make('icon')
                    ->label('Icon')
                    ->circular(),
                Tables\Columns\TextColumn::make('packageCategory.category_name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->searchable()->sortable(),
                Tables\Columns\ToggleColumn::make('status')->label('Status')->onColor('success')->offColor('danger'),
                Tables\Columns\TextColumn::make('created_at')->date()->label('Created At')->sortable(),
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
            'index' => Pages\ListPackageSubcategories::route('/'),
            'create' => Pages\CreatePackageSubcategory::route('/create'),
            'edit' => Pages\EditPackageSubcategory::route('/{record}/edit'),
        ];
    }
}
