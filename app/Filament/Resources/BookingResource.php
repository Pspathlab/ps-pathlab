<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Filament\Resources\BookingResource\RelationManagers;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Booking Management';
    protected static ?string $navigationLabel = 'View Bookings';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Grid::make(12) // 12-column grid
                ->schema([
                    Forms\Components\Select::make('lab_center_id')
                        ->label('Lab Center')
                        ->options(\App\Models\Lab::pluck('name', 'id'))
                        ->searchable()
                        ->native(false)
                        ->required()
                        ->disabled()
                        ->rules(['required', 'exists:labs,id'])
                        ->validationMessages([
                            'required' => 'Please select a Lab Center.',
                            'exists'   => 'The selected Lab Center is invalid.',
                        ])
                        ->columnSpan(6), // half width

                    Forms\Components\Select::make('collection_center_id')
                        ->label('Collection Center')
                        ->options(\App\Models\CollectionCentre::pluck('centre_name', 'id'))
                        ->searchable()
                        ->disabled()
                        ->columnSpan(6), // half width
                ]),

            Forms\Components\Grid::make(12)
                ->schema([
                    Forms\Components\Select::make('doctor_id')
                        ->label('Doctor Name')
                        ->options(\App\Models\Doctor::pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->rules(['required', 'exists:doctors,id'])
                        ->columnSpan(6),

                    Forms\Components\Select::make('client_id')
                        ->label('Client Name')
                        ->options(\App\Models\Client::pluck('client_name', 'id'))
                        ->searchable()
                        ->disabled()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('billing_type', $state ? 'credit' : 'cash');
                        })
                        ->columnSpan(6),
                ]),

            Forms\Components\Grid::make(12)
                ->schema([
                    Forms\Components\Select::make('billing_type')
                        ->label('Billing Type')
                        ->options([
                            'cash' => 'Cash',
                            'credit' => 'Credit',
                        ])
                        ->default('credit')
                        ->required()
                        ->native(false)
                        ->reactive()
                        ->disabled()
                        ->columnSpan(6),

                    Forms\Components\Select::make('collection_boy_id')
                        ->label('Collection Boy')
                        ->options(\App\Models\CollectionBoy::pluck('full_name', 'id'))
                        ->searchable()
                        ->nullable()
                        ->columnSpan(6),

                    Forms\Components\TextInput::make('discount_percent')
                        ->label('Overall Discount (%)')
                        ->nullable()
                         ->disabled()
                        ->columnSpan(6),

                    Forms\Components\TextInput::make('discount_flat')
                        ->label('Overall Flat Discount (₹)')
                        ->nullable()
                        ->disabled()
                        ->columnSpan(6),

                    Forms\Components\Textarea::make('discount_note')
                        ->label('Discount Note')
                        ->nullable()
                        ->columnSpan(6),

                    Forms\Components\TextInput::make('total_mrp')
                        ->label('Total Mrp')
                        ->nullable()
                        ->disabled()
                        ->columnSpan(6),

                    Forms\Components\TextInput::make('sub_total')
                        ->label('Sub Total')
                        ->nullable()
                        ->disabled()
                        ->columnSpan(6),

                    Forms\Components\FileUpload::make('document_path')
                        ->label('Upload Document')
                        ->multiple()
                        ->disk('private')
                        ->directory('booking-documents')
                        ->downloadable() // Filament will try to download from the disk
                        ->getUploadedFileNameForStorageUsing(fn ($file) => (string) \Str::uuid() . '.' . $file->getClientOriginalExtension())
                        ->dehydrated(fn ($state) => !empty($state))
                        ->default(fn ($record) => $record?->document_path ?? [])
                        ->columnSpan(6),
                ]),
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                    Tables\Columns\TextColumn::make('patient.uhid')
                    ->label('UHID')->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                    Tables\Columns\TextColumn::make('patient_full_name')
                        ->label('Patient')
                        ->getStateUsing(function ($record) {
                            return trim($record->patient->first_name . ' ' . 
                                        ($record->patient->middle_name ?? '') . ' ' . 
                                        $record->patient->last_name);
                        })
                        ->searchable(
                            query: function ($query, $search) {
                                $query->whereHas('patient', function ($q) use ($search) {
                                    $q->where('first_name', 'like', "%{$search}%")
                                      ->orWhere('middle_name', 'like', "%{$search}%")
                                      ->orWhere('last_name', 'like', "%{$search}%")
                                      ->orWhere('mobile', 'like', "%{$search}%");
                                });
                            }
                        ),

                    Tables\Columns\TextColumn::make('patient.mobile')
                        ->label('Mobile')
                        ->searchable(),

                    Tables\Columns\TextColumn::make('order_id')
                        ->label('Bill Number')
                        ->searchable(),

                    Tables\Columns\TextColumn::make('doctor.name')
                        ->label('Doctor')
                        ->sortable()
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: true),

                    Tables\Columns\TextColumn::make('labCenter.name')
                        ->label('Lab Center')
                        ->searchable(),

                    Tables\Columns\TextColumn::make('total_mrp')
                        ->label('Total MRP (₹)')
                        ->money('INR')
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true), 

                    Tables\Columns\TextColumn::make('sub_total')
                        ->label('Sub Total (₹)')
                        ->money('INR')
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),   

                    Tables\Columns\TextColumn::make('created_at')
                        ->label('Created Date & Time')
                        ->dateTime('d M Y, h:i A')
                        ->sortable()
                        ->searchable()
                        ->toggleable(isToggledHiddenByDefault: false),

                    Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Created By')
                    ->sortable()
                    ->searchable(),

                    Tables\Columns\TextColumn::make('updatedBy.name')
                    ->label('Updated By')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ])
            ->defaultSort('created_at', 'desc')
                ->filters([
                    Tables\Filters\SelectFilter::make('lab_center_id')
                        ->relationship('labCenter', 'name')
                        ->label('Lab Center'),

                    Tables\Filters\SelectFilter::make('doctor_id')
                        ->relationship('doctor', 'name')
                        ->label('Doctor'),

                     Tables\Filters\Filter::make('created_at')
                        ->label('Booking Date')
                        ->form([
                            Forms\Components\DatePicker::make('from')
                                ->label('From Date'),
                            Forms\Components\DatePicker::make('to')
                                ->label('To Date'),
                        ])
                        ->query(function ($query, array $data) {
                            return $query
                                ->when($data['from'], fn($q, $from) => $q->whereDate('created_at', '>=', $from))
                                ->when($data['to'], fn($q, $to) => $q->whereDate('created_at', '<=', $to));
                        }),
                        
                    Tables\Filters\SelectFilter::make('date_filter')
                        ->label('Quick Date Filter')
                        ->options([
                            'today' => 'Today',
                            'last_week' => 'Last Week',
                            'last_month' => 'Last Month',
                        ])
                        ->query(function(Builder $query, array $data): Builder {
                            return match ($data['value'] ?? null) {
                                'today' => $query->whereDate('created_at', \Carbon\Carbon::today()),
                                'last_week' => $query->whereDate('created_at', '>=', \Carbon\Carbon::now()->subWeek()),
                                'last_month' => $query->whereDate('created_at', '>=', \Carbon\Carbon::now()->subMonth()),
                                default => $query
                            };
                        }),
                ])
                ->actions([
                     // Custom Print Action
                    Tables\Actions\Action::make('print')
                        ->label('Print')
                        ->icon('heroicon-o-printer')
                        ->url(fn ($record) => route('bookings.print', $record), true) // open in new tab
                        ->openUrlInNewTab(),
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
           RelationManagers\BookingPaymentsRelationManager::class,
        RelationManagers\BookingTestsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['bookingTests.test']);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
