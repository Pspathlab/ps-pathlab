<?php

namespace App\Filament\Resources;

use App\Models\Test;
use App\Models\Department;
use App\Models\SubDepartment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Select, Repeater, RichEditor, Textarea, Hidden, Section, Radio};
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Components\Placeholder;
use Filament\Tables\Columns\ToggleColumn;


class TestResource extends Resource
{
    protected static ?string $model = Test::class;
    protected static ?string $navigationIcon = 'heroicon-o-eye-dropper';
    protected static ?string $navigationLabel = 'Test Name create And Edit';  
    protected static ?string $navigationGroup = 'Our Business Partner';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Radio::make('test_type')
                    ->label('Test Type')
                    ->options([
                        'Individual' => 'Individual',
                        'Profile' => 'Profile',
                    ])
                    ->reactive()
                    ->required(),

                TextInput::make('test_name')
                    ->label('Test Name')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('department_id')
                ->label('Department')
                ->options(Department::pluck('name', 'id')->filter()->toArray())
                ->required()
                ->reactive()
                ->afterStateUpdated(function (Set $set, ?string $state) {
                    if ($state) {
                        $department = Department::find($state);
                        if ($department) {
                            $prefix = strtoupper(substr($department->name, 0, 3));
                            $count = Test::where('test_code', 'like', "$prefix%")->count();
                            $nextCode = $prefix . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
                            $set('test_code', $nextCode);
                        }
                    }
                }),

                TextInput::make('test_code')
                    ->label('Test Code')
                    ->helperText('Test Code is auto generated and not clickable.')
                    ->required()
                    ->disabled()
                    ->dehydrated(),
                

                Select::make('sub_department_id')
    ->label('Sub Department')
    ->required()
    ->searchable()
    ->reactive()
    ->options(function (callable $get) {
    $departmentId = $get('department_id');

    if (!$departmentId) {
        return [];
    }

    return \App\Models\SubDepartment::where('department_id', $departmentId)
        ->get()
        ->filter(fn ($item) => !is_null($item->name))  // Filter out any null names
        ->pluck('name', 'id')
        ->toArray();
})
    ->disabled(fn (callable $get) => !$get('department_id'))
    ->hint('Select Department first'),


                Select::make('sample_type')
                    ->label('Sample Type')
                    ->required()
                    ->options([
                        'Blood' => 'Blood',
                        'Urine' => 'Urine',
                        'Stool' => 'Stool',
                        'Saliva' => 'Saliva',
                        'Sputum' => 'Sputum',
                        'Semen' => 'Semen',
                        'Tissue' => 'Tissue',
                        'Cells' => 'Cells',
                        'Hair' => 'Hair',
                        'Nail Clippings' => 'Nail Clippings',
                        'Breath' => 'Breath',
                        'Skin' => 'Skin',
                        'Lymphatic Fluid' => 'Lymphatic Fluid',
                        'Bone Marrow' => 'Bone Marrow',
                        'Other Bodily Fluids' => 'Other Bodily Fluids',
                        'None' => 'None',
                    ]),

                RichEditor::make('test_description')
                    ->label('Test Description'),

                Repeater::make('multiple_test_names')
                    ->label('Multiple Test Name')
                    ->schema([
                        TextInput::make('name')->label('Name'),
                    ])
                    ->defaultItems(1)
                    ->createItemButtonLabel('Add Test Name'),

                    Repeater::make('including_parameter')
                        ->label('Including Parameters')
                        ->schema([
                            TextInput::make('name')->label('Parameter'),
                        ])
                        ->hidden(fn (Get $get) => $get('test_type') !== 'Profile')
                        ->defaultItems(1)
                        ->createItemButtonLabel('Add Parameter')
                        ->columns(1),

                        Forms\Components\FileUpload::make('image')
                            ->label('Test Image')
                            ->image()
                            ->hint('Image size must be 300×300 px only.')
                            ->directory('tests')
                            ->nullable(),

                        Forms\Components\Select::make('healthConcerns')
                            ->multiple()
                            ->relationship('healthConcerns', 'name')
                            ->preload()
                            ->label('Health Concerns'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('test_name')->searchable(),
                TextColumn::make('test_code')->searchable(),
                TextColumn::make('test_type')->searchable(),
                TextColumn::make('department.name')->label('Department')->searchable(),
               // TextColumn::make('subDepartment.name')->label('Sub Department'),
                ToggleColumn::make('status')
                    ->label('Status')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('show_to_public')
                    ->label('Public')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                ToggleColumn::make('popular')
                    ->label('popular')
                    ->onColor('success')
                    ->offColor('danger')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('createdBy.name') 
                ->label('Created By')
                ->sortable()
                ->searchable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y')
                    ->sortable(),

                TextColumn::make('updatedBy.name')
                    ->label('Updated By')
                    ->sortable()
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => TestResource\Pages\ListTests::route('/'),
            'create' => TestResource\Pages\CreateTest::route('/create'),
            'edit' => TestResource\Pages\EditTest::route('/{record}/edit'),
        ];
    }
}

