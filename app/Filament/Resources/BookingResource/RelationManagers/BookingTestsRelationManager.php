<?php

namespace App\Filament\Resources\BookingResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class BookingTestsRelationManager extends RelationManager
{
    protected static string $relationship = 'bookingTests'; // matches Booking model relation
    protected static ?string $recordTitleAttribute = 'id';

    public function table(Tables\Table $table): Tables\Table
{
    return $table
        ->columns([
            TextColumn::make('type')
                ->label('Type')
                ->badge()
                ->colors([
                    'primary' => 'test',
                    'success' => 'package',
                ])
                ->sortable(),

            TextColumn::make('name')
                ->label('Name')
                ->getStateUsing(function ($record) {
                    if ($record->type === 'test') {
                        return $record->test?->test_name ?? '-';
                    } elseif ($record->type === 'package') {
                        return $record->package?->package_name ?? '-';
                    }
                    return '-';
                })
                ->searchable(),

            TextColumn::make('code')
                ->label('Code')
                ->getStateUsing(function ($record) {
                    if ($record->type === 'test') {
                        return $record->test?->test_code ?? '-';
                    } elseif ($record->type === 'package') {
                        return $record->package?->package_code ?? '-';
                    }
                    return '-';
                }),

            TextColumn::make('mrp')
                ->label('MRP')
                ->money('INR')
                ->sortable(),

            TextColumn::make('percent')
                ->label('% Off'),

            TextColumn::make('flat')
                ->label('Flat Off'),

            TextColumn::make('final_price')
                ->label('Final Price')
                ->money('INR')
                ->sortable(),
        ])
        ->filters([])
        ->headerActions([])
        ->actions([])
        ->bulkActions([]);
}

}
