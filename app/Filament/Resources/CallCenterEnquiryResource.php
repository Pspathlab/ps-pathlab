<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CallCenterEnquiryResource\Pages;
use App\Filament\Resources\CallCenterEnquiryResource\RelationManagers;
use App\Models\CallCenterEnquiry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;



class CallCenterEnquiryResource extends Resource
{
    protected static ?string $model = CallCenterEnquiry::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationLabel = 'Call Center Enquiries';   //  sidebar name
    protected static ?string $pluralModelLabel = 'Call Center Enquiries';  //  page title
    protected static ?string $modelLabel = 'Enquiry';             //  single record

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('email')->email(),
                Forms\Components\TextInput::make('phone')->required(),
                Forms\Components\Textarea::make('message'),
                Forms\Components\TextInput::make('partner'),
                Forms\Components\FileUpload::make('file_path')
                    ->label('Resume / Prescription')
                    ->directory('call-center-enquiries')
                    ->preserveFilenames()
                    ->downloadable(),
                Forms\Components\Select::make('source_form')
                    ->label('Source Form')
                    ->options([
                        'home_form' => 'Home Page Form',
                        'contact_form' => 'Contact Form',
                        'partner_form' => 'Partner Form',
                        'job_form' => 'Job Apply Form',
                        'lab_form' => 'Lab Request Form',
                        'prescription_form' => 'Prescription Upload Form',
                        'other' => 'Other',
                    ]),
                Forms\Components\Textarea::make('remark'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('phone')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable()->limit(25),
                Tables\Columns\BadgeColumn::make('source_form')->colors([
                    'primary' => 'home_form',
                    'success' => 'contact_form',
                    'warning' => 'partner_form',
                    'danger' => 'job_form',
                    'gray' => 'other',
                ]),
                Tables\Columns\TextColumn::make('file_path')
                    ->label('Resume/Prescription')
                    ->url(fn ($record) => $record->file_path ? asset('storage/' . $record->file_path) : null)
                    ->openUrlInNewTab()
                    ->limit(20)
                    ->icon('heroicon-o-document')
                    ->color('primary'),
                Tables\Columns\TextColumn::make('remark')->limit(20),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('source_form')
                    ->label('Filter by Source')
                    ->options([
                        'home_form' => 'Home Page Form',
                        'contact_form' => 'Contact Form',
                        'partner_form' => 'Partner Form',
                        'job_form' => 'Job Apply Form',
                        'lab_form' => 'Lab Request Form',
                        'prescription_form' => 'Prescription Upload Form',
                        'other' => 'Other',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCallCenterEnquiries::route('/'),
            'create' => Pages\CreateCallCenterEnquiry::route('/create'),
            'edit' => Pages\EditCallCenterEnquiry::route('/{record}/edit'),
        ];
    }
}
