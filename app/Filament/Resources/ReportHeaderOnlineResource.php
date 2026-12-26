<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportHeaderOnlineResource\Pages;
use App\Filament\Resources\ReportHeaderOnlineResource\RelationManagers;
use App\Models\ReportHeaderOnline;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\BadgeColumn;

class ReportHeaderOnlineResource extends Resource
{
    protected static ?string $model = ReportHeaderOnline::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationGroup = 'Settings';
     protected static ?string $navigationLabel = 'Report Header & Footer Online';

    public static function form(Form $form): Form
    {
       return $form->schema([
            Forms\Components\Select::make('lab_id')
                ->label('Lab')
                ->relationship('lab', 'name')
                ->nullable(),
            Forms\Components\TextInput::make('title')->label('Title')->maxLength(191),
            Forms\Components\FileUpload::make('header_image')
                ->label('Header Image')
                ->image()
                ->imageEditor()
                ->directory('report_headers')
                ->enableOpen()
                ->enableDownload()
                ->maxSize(2048),
            Forms\Components\FileUpload::make('footer_image')
                ->label('Footer Image')
                ->image()
                ->imageEditor()
                ->directory('report_headers')
                ->enableOpen()
                ->enableDownload()
                ->maxSize(2048),
            Forms\Components\Toggle::make('active')->label('Active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('lab.name')->label('Lab'),
            Tables\Columns\TextColumn::make('title'),
            Tables\Columns\ImageColumn::make('header_image')->label('Header')->square(),
            Tables\Columns\ImageColumn::make('footer_image')->label('Footer')->square(),
            BadgeColumn::make('active')
                ->label('Active')
                ->formatStateUsing(fn($state) => $state ? 'Active' : 'Inactive')
                ->colors([
                    'success' => fn($state) => $state === 1 || $state === true,
                    'secondary' => fn($state) => $state === 0 || $state === false,
                ]),
        ])->actions([
            Tables\Actions\EditAction::make(),
        ])->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListReportHeaderOnlines::route('/'),
            'create' => Pages\CreateReportHeaderOnline::route('/create'),
            'edit' => Pages\EditReportHeaderOnline::route('/{record}/edit'),
        ];
    }
}
