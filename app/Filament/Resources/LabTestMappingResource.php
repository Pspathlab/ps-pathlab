<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LabTestMappingResource\Pages;
use App\Filament\Resources\LabTestMappingResource\RelationManagers;
use App\Models\LabTestMapping;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\{TextInput, Select, Textarea, Toggle};
use Filament\Tables\Columns\{TextColumn, ToggleColumn};
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tab;

class LabTestMappingResource extends Resource
{
    protected static ?string $model = LabTestMapping::class;

    protected static ?string $navigationIcon = 'heroicon-o-funnel';
    protected static ?string $navigationLabel = 'Lab Test Maping and Edit';  
    protected static ?string $navigationGroup = 'Our Business Partner';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Lab Test Mapping')
                ->columnSpanFull()
                ->tabs([
                     Tabs\Tab::make('Basic Mapping')->schema([
                        Select::make('lab_id')
                            ->label('Select Lab Name')
                            ->relationship(
                                name: 'lab',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->where('status', 1)
                            )
                            ->required(),

                        Select::make('test_id')
                            ->label('Test Name')
                            ->relationship(
                                name: 'test',
                                titleAttribute: 'test_name',
                                modifyQueryUsing: fn ($query) => $query->where('status', 1)
                            )
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $test = \App\Models\Test::with(['department', 'subDepartment'])->find($state);
                                if ($test) {
                                    $set('test_type', $test->test_type);
                                    $set('department', $test->department->name ?? '');
                                    $set('sub_department', $test->subDepartment->name ?? '');
                                    $set('test_code', $test->test_code);
                                    $set('sample_type', $test->sample_type);
                                }
                            }),

                        TextInput::make('test_type')
                            ->label('Test Type')
                            ->disabled()
                            ->dehydrated(true) // Save it to DB
                            ->helperText('This is an auto-generated field'),

                        TextInput::make('department')
                            ->label('Department')
                            ->disabled()
                            ->dehydrated(true)
                            ->helperText('This is an auto-generated field'),

                        TextInput::make('sub_department')
                            ->label('Sub Department')
                            ->disabled()
                            ->dehydrated(true)
                            ->helperText('This is an auto-generated field'),

                        TextInput::make('test_code')
                            ->label('Test Code')
                            ->disabled()
                            ->dehydrated(true)
                            ->helperText('This is an auto-generated field'),

                        TextInput::make('sample_type')
                            ->label('Sample Type')
                            ->disabled()
                            ->dehydrated(true)
                            ->helperText('This is an auto-generated field'),
                 
                        TextInput::make('mrp_price')->numeric()->required(),
                        TextInput::make('b2b_price')->numeric()->required(),
                        TextInput::make('offer_price')->numeric()->required(),

                        TextInput::make('tat')->label('TAT (Turn Around Time)'),
                        TextInput::make('method'),
                        Textarea::make('sample_collection_instructions'),
                        TextInput::make('volume'),
                        TextInput::make('time_of_collection'),
                        TextInput::make('reporting_time')->label('Reporting Time'),
                         Textarea::make('test_preparation')->label('Test Preparation'),
                        Textarea::make('special_instructions'),
                        TextInput::make('container_name'),
                        TextInput::make('sample_stability'),

                        Toggle::make('nabl')->label('NABL'),
                        Toggle::make('nabh')->label('NABH'),
                    ]),

                     Tabs\Tab::make('Additional Recommended Fields')->schema([
                        Select::make('applicable_gender')
                            ->options(['Male' => 'Male', 'Female' => 'Female', 'Both' => 'Both']),

                        Select::make('age_group')
                            ->options(['Pediatric' => 'Pediatric', 'Adult' => 'Adult', 'Geriatric' => 'Geriatric']),

                        Select::make('service_type')
                            ->options(['Lab Visit' => 'Lab Visit', 'Home Visit' => 'Home Visit', 'Both' => 'Both']),

                        Select::make('performing_location')
                            ->options(['In-house' => 'In-house', 'Outsourced' => 'Outsourced', 'Partner Lab' => 'Partner Lab'])
                            ->reactive(),

                        TextInput::make('external_lab_name')
                            ->label('External Lab Name')
                            ->visible(fn ($get) => in_array($get('performing_location'), ['Outsourced', 'Partner Lab']))
                            ->requiredIf('performing_location', ['Outsourced', 'Partner Lab']),
                    ]),
                ]),
            ]);
    }
   

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('lab.name')->label('Lab Name')->searchable(),
                TextColumn::make('test.test_name')->label('Test Name')->searchable(),
                TextColumn::make('test_code')->searchable(),
               // TextColumn::make('department')->searchable(),
                //TextColumn::make('sub_department'),
                //TextColumn::make('mrp_price')->money('INR')->searchable(),
               // TextColumn::make('b2b_price')->money('INR'),
                TextColumn::make('offer_price')->money('INR')->searchable(),
                //TextColumn::make('tat')->label('TAT'),
                ToggleColumn::make('is_public')->label('Public')->onColor('success')
                    ->offColor('danger'),
                ToggleColumn::make('is_active')->label('Status')->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('createdBy.name')->label('Created By')->sortable()->searchable(),
                TextColumn::make('created_at')->dateTime('d M Y')->label('Created At')->sortable(),
                TextColumn::make('updatedBy.name')->label('Updated By')->sortable()->searchable(),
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
            'index' => Pages\ListLabTestMappings::route('/'),
            'create' => Pages\CreateLabTestMapping::route('/create'),
            'edit' => Pages\EditLabTestMapping::route('/{record}/edit'),
        ];
    }
}
