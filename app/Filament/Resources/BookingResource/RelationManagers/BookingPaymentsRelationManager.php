<?php

namespace App\Filament\Resources\BookingResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class BookingPaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments'; // matches Booking model relation
    protected static ?string $recordTitleAttribute = 'id';

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('payment_type')->label('Payment Type')->sortable(),
                TextColumn::make('receipt_number')->label('Receipt Number')->sortable(),
                TextColumn::make('amount')->label('Amount')->money('INR')->sortable(),
                TextColumn::make('transaction_id')->label('Transaction ID'),
                TextColumn::make('payment_remarks')->label('Remarks'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //Tables\Actions\CreateAction::make(),
            ])
            ->actions([
               // Tables\Actions\EditAction::make(),
               // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                //Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
