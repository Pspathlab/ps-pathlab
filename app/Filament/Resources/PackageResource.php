<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages;
use App\Filament\Resources\PackageResource\RelationManagers;
use App\Models\Package;
use App\Models\Test;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\ToggleColumn;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Package Name - Create & Edit';  
    protected static ?string $navigationGroup = 'Our Business Partner';

    protected static function mutateFormDataBeforeCreate(array $data): array
    {

        $data['total_parameter'] = static::calculateTotalParameters($data['test_ids'] ?? []);
        return $data;
    }
    protected static function calculateTotalParameters($testIds): int
    {
        $total = 0;

        $tests = \App\Models\Test::whereIn('id', $testIds ?? [])->get();

        foreach ($tests as $test) {
            if ($test->test_type === 'Profile') {
                $params = is_array($test->including_parameter)
                    ? $test->including_parameter
                    : json_decode($test->including_parameter, true);

                $total += is_array($params) ? count($params) : 0;
            } else {
                // For 'Individual' test type, count as 1
                $total += 1;
            }
        }

        return $total;
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                     TextInput::make('package_name')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            $prefix = strtoupper(Str::slug(Str::limit($state, 3, ''), ''));
                            $nextId = \App\Models\Package::max('id') + 1;
                            $code = $prefix . str_pad($nextId, 3, '0', STR_PAD_LEFT);
                            $set('package_code', $code);
                        }),

                    TextInput::make('package_code')
                        ->required()
                        ->readOnly()
                        ->dehydrated(true),

                    Select::make('category_ids')
                        ->label('Package Categories')
                        ->options(
                                    \App\Models\PackageCategory::where('status', true)
                                        ->pluck('category_name', 'id')
                                )
                        ->multiple()
                        ->required(),

                    Select::make('subcategory_ids')
                        ->label('Package Subcategories')
                        ->options(
                                    \App\Models\PackageSubcategory::where('status', true)
                                        ->pluck('name', 'id')
                                )
                        ->multiple(),

                    Textarea::make('description'),

                    Select::make('test_ids')
                            ->label('Tests Included')
                            ->options(
                                    \App\Models\Test::where('status', 1)
                                        ->pluck('test_name', 'id')
                                )
                            ->multiple()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('total_parameter', static::calculateTotalParameters($state));
                            })
                            ->afterStateHydrated(function ($state, callable $set) {
                                $set('total_parameter', static::calculateTotalParameters($state));
                            }),

                        TextInput::make('total_parameter')
                            ->label('Total Parameters')
                            ->hint('Automatically calculated from selected tests')
                            ->dehydrated(true),

                    FileUpload::make('image')->image(),

                    Textarea::make('preparation'),

                    Select::make('sample_types')
                        ->label('Sample Types')
                        ->options(function (callable $get) {
                            $selectedTests = $get('test_ids') ?? [];

                            return Test::whereIn('id', $selectedTests)
                                ->pluck('sample_type')
                                ->unique()
                                ->mapWithKeys(fn($item) => [$item => ucfirst($item)])
                                ->toArray();
                        })
                        ->multiple()
                        ->dehydrated(false)
                        ->reactive()
                        ->disabled(fn (callable $get) => empty($get('test_ids')))
                        ->hint('Fetched from selected tests'),

                    TextInput::make('mrp_price')->numeric()->required(),
                    TextInput::make('offer_price')->numeric(),

                    TextInput::make('reporting_time'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('package_name')
                    ->label('Package Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('package_code')
                    ->label('Code')
                    ->sortable(),

                TextColumn::make('mrp_price')->label('MRP')->sortable(),
                TextColumn::make('offer_price')->label('Offer Price')->sortable(),

                ToggleColumn::make('popular')
                    ->label('popular')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('status')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('is_public')
                    ->label('Public')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->date()
                    ->sortable(),

                TextColumn::make('createdBy.name')
                    ->label('Created By')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('updatedBy.name')
                    ->label('Updated By')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
