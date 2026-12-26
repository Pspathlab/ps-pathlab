<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageMappingResource\Pages;
use App\Filament\Resources\PackageMappingResource\RelationManagers;
use App\Models\PackageMapping;
use App\Models\Lab;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\{Select, TextInput, Toggle, Grid, Radio, Textarea};
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;


class PackageMappingResource extends Resource
{
    protected static ?string $model = PackageMapping::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Package Name Mapping & Edit';  
    protected static ?string $navigationGroup = 'Our Business Partner';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                     Grid::make(2)->schema([
                    Select::make('package_id')
                        ->label('Package Name')
                        ->options(
                                Package::where('status', 1)
                                    ->pluck('package_name', 'id')
                            )
                        ->searchable()
                        ->required(),

                    Select::make('lab_id')
                        ->label('Lab Name')
                        ->options(
                            \App\Models\Lab::where('status', 1)
                                ->pluck('name', 'id')
                        )
                        ->searchable()
                        ->required(),

                    TextInput::make('b2b_price')
                        ->label('B2B Price')
                        ->numeric()
                        ->step(0.01),

                    Select::make('test_performing_location')
                        ->label('Test Performing Location')
                        ->options([
                            'Inhouse' => 'Inhouse',
                            'Outsource' => 'Outsource',
                            'Partner Lab' => 'Partner Lab',
                        ])
                        ->reactive()
                        ->afterStateUpdated(fn ($state, callable $set) => $set('other_lab_name', null)),

                    TextInput::make('other_lab_name')
                        ->label('Specify Lab Name')
                        ->visible(fn (callable $get) => in_array($get('test_performing_location'), ['Outsource', 'Partner Lab']))
                        ->required(fn (callable $get) => in_array($get('test_performing_location'), ['Outsource', 'Partner Lab'])),

                    Select::make('service_type')
                        ->label('Service Type')
                        ->options([
                            'Home Visit' => 'Home Visit',
                            'Lab Visit' => 'Lab Visit',
                            'Both' => 'Both',
                        ])
                        ->required(),
                 ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('package.package_name')->label('Package'),
                TextColumn::make('lab.name')->label('Lab'),
                TextColumn::make('b2b_price')->label('B2B Price'),
                ToggleColumn::make('status')->label('Status')->onColor('success')
                    ->offColor('danger'),
                ToggleColumn::make('is_public')->label('Public')->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('createdBy.name')->label('Created By'),
                TextColumn::make('updatedBy.name')->label('Updated By'),
                TextColumn::make('created_at')->since(),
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
            'index' => Pages\ListPackageMappings::route('/'),
            'create' => Pages\CreatePackageMapping::route('/create'),
            'edit' => Pages\EditPackageMapping::route('/{record}/edit'),
        ];
    }
}
