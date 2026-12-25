<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Filament\Resources\SubscriptionResource\RelationManagers;
use App\Models\Subscription;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Actions\ExportAction;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DoctorsExport;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\Toggle;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('email')->required()->email()->unique(ignoreRecord: true),
                Toggle::make('is_active')->label('Active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->searchable()->sortable(),
                ToggleColumn::make('is_active')
                ->label('Status')
                ->onIcon('heroicon-o-check-circle')
                ->offIcon('heroicon-o-x-circle')
                ->onColor('success')
                ->offColor('danger')
                ->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                 TernaryFilter::make('is_active')->label('Active Status')
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])

            ->headerActions([

    Action::make('exportExcel')
        ->label('Excel')
        ->icon('heroicon-s-document-arrow-down')
        ->action(function () {
            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SubscriptionsExport, 'subscriptions.xlsx');
        }),

    Action::make('exportCsv')
        ->label('CSV')
        ->icon('heroicon-s-document-arrow-down')
        ->action(function () {
            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SubscriptionsExport, 'subscriptions.csv', \Maatwebsite\Excel\Excel::CSV);
        }),

    Action::make('exportPdf')
        ->label('PDF')
        ->icon('heroicon-s-document-arrow-down')
        ->action(function () {
            $subscriptions = \App\Models\Subscription::all()->map(function ($sub) {
                foreach ($sub->getAttributes() as $key => $value) {
                    if (is_string($value)) {
                        $sub->$key = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $value);
                        $sub->$key = mb_convert_encoding($sub->$key, 'UTF-8', 'UTF-8');
                    }
                }
                return $sub;
            });

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('filament.exports.subscriptions-pdf', compact('subscriptions'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                    'defaultFont' => 'DejaVu Sans',
                ]);

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->stream();
            }, 'subscriptions.pdf');
        }),

    Action::make('print')
        ->label('Print')
        ->icon('heroicon-s-printer')
        ->url(route('subscriptions.print')) // Create this route if needed
        ->openUrlInNewTab(),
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
            'index' => Pages\ListSubscriptions::route('/'),
            'create' => Pages\CreateSubscription::route('/create'),
            'edit' => Pages\EditSubscription::route('/{record}/edit'),
        ];
    }
}
