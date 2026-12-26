<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportHeaderResource\Pages;
use App\Models\Lab;
use App\Models\ReportHeader;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReportHeaderResource extends Resource
{
    protected static ?string $model = ReportHeader::class;

    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Report Header & Footer Offline';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('lab_id')
                ->label('Select Lab')
                ->options(Lab::pluck('name', 'id'))
                ->required(),

            Forms\Components\FileUpload::make('header_image')
                ->label('Header Image')
                ->image()
                ->imageEditor()  
                ->directory('header-logo')
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('footer_image')
                ->label('Footer Image')
                ->image()
                ->imageEditor()  
                ->directory('footer-logo')
                ->columnSpanFull(),

            Forms\Components\Toggle::make('active')
                ->label('Active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lab.name')->label('Lab Name')->sortable(),
                Tables\Columns\ImageColumn::make('header_image')->label('Header'),
                Tables\Columns\ImageColumn::make('footer_image')->label('Footer'),
                Tables\Columns\IconColumn::make('active')
                    ->boolean()
                    ->label('Status'),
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


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReportHeaders::route('/'),
            'create' => Pages\CreateReportHeader::route('/create'),
            'edit' => Pages\EditReportHeader::route('/{record}/edit'),
        ];
    }
}
