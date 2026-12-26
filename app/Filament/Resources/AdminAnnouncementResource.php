<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminAnnouncementResource\Pages;
use App\Filament\Resources\AdminAnnouncementResource\RelationManagers;
use App\Models\AdminAnnouncement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Spatie\Permission\Models\Role;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ToggleColumn;

class AdminAnnouncementResource extends Resource
{
    protected static ?string $model = AdminAnnouncement::class;

     protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Toggle::make('display_announcement')->label('Display Announcement'),
            TextInput::make('title')->required(),
            RichEditor::make('announcement_message')->nullable(),
            FileUpload::make('image')
                ->image()
                ->directory('admin-announcements')
                ->nullable(),
            MultiSelect::make('visible_roles')
                ->label('Visible To (Roles)')
                ->options(Role::all()->pluck('name', 'id'))
                ->helperText('Choose roles that should see this announcement on dashboard'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('title')->limit(50),
                    TextColumn::make('visible_roles')
                        ->label('Visible Roles')
                        ->formatStateUsing(function ($state) {
                            // Ensure we have an array of IDs
                            if (is_string($state)) {
                                $decoded = json_decode($state, true);
                                $state = is_array($decoded) ? $decoded : explode(',', $state);
                            }

                            // Fetch all matching role names
                            return Role::whereIn('id', $state)
                                ->pluck('name')
                                ->map(fn ($name) => ucfirst($name))
                                ->implode(', ');
                        }),
                    ToggleColumn::make('display_announcement')
                    ->label('Display')
                    ->onColor('success')
                    ->offColor('danger'),
                    TextColumn::make('created_at')->date(),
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
            'index' => Pages\ListAdminAnnouncements::route('/'),
            'create' => Pages\CreateAdminAnnouncement::route('/create'),
            'edit' => Pages\EditAdminAnnouncement::route('/{record}/edit'),
        ];
    }
}
