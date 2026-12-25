<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Filament\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Blog Details')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 1,
                            'md' => 2,
                        ])
                            ->schema([
                                DatePicker::make('posting_date')
                                    ->label('Blog Posting Date')
                                    ->native(false)
                                    ->prefixIcon('heroicon-o-calendar-days')
                                    ->extraInputAttributes([
                                        'class' => 'form-control ps-5',
                                        'placeholder' => 'Select date',
                                    ])
                                    ->required(),

                                TextInput::make('title')
                                    ->label('Blog Title')
                                    ->extraInputAttributes([
                                        'class' => 'form-control',
                                    ])
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) =>
                                        $set('slug', $state ? Str::slug($state) : '')
                                    ),

                                Forms\Components\Select::make('category')
                                    ->label('Category')
                                    ->options([
                                        'Health Tips' => 'Health Tips',
                                        'Diagnostics' => 'Diagnostics',
                                        'Nutrition' => 'Nutrition',
                                        'Disease Awareness' => 'Disease Awareness',
                                        'Wellness' => 'Wellness',
                                    ])
                                    ->searchable(),

                                TextInput::make('slug')
                                    ->label('Blog URL')
                                    ->extraInputAttributes([
                                        'class' => 'form-control',
                                    ])
                                    ->required()
                                    ->maxLength(250)
                                    ->readOnly()
                                    ->helperText('This URL is auto-generated and read-only.')
                                    ->extraAttributes([
                                        'style' => 'cursor:not-allowed;',
                                        'title' => 'Auto-generated. This field is read-only.',
                                    ]),

                                FileUpload::make('image')
                                    ->label('Blog Image')
                                    ->extraInputAttributes([
                                        'class' => 'form-control',
                                    ])
                                    ->disk('public')
                                    ->directory('blog-images')
                                    ->image()
                                    ->imageResizeMode('cover')
                                    ->imageResizeTargetWidth(600)
                                    ->imageResizeTargetHeight(450)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->required(),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('Full Description')
                    ->schema([
                        RichEditor::make('description')
                            ->label('Full Description')
                            ->hiddenLabel()
                            ->extraAttributes([
                                'class' => 'form-control',
                            ])
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'undo',
                            ])
                            ->required()
                            ->extraAttributes([
                                'class' => 'blog-description-editor min-h-[220px]',
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('SEO Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Meta Title')
                                    ->maxLength(255)
                                    ->extraInputAttributes([
                                        'class' => 'form-control',
                                    ]),
                                Textarea::make('meta_description')
                                    ->label('Meta Description')
                                    ->maxLength(500)
                                    ->extraInputAttributes([
                                        'class' => 'form-control',
                                    ])
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),

            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->limit(50)->searchable(),
                TextColumn::make('posting_date')->date(),
                TextColumn::make('created_at')->since(),
            ])
            ->filters([
               Tables\Filters\SelectFilter::make('date_filter')
                ->label('Date Filter')
                ->options([
                    'today' => 'Today',
                    'last_week'=> 'Last Week',
                    'last_month' => 'Last Month'
                ])->query(function(Builder $query,array $data):Builder{
                    return match ($data['value'] ?? null){
                        'today' => $query->whereDate('created_at', Carbon::today()),
                        'last_week' => $query->whereDate('created_at','>=',Carbon::now()->subWeek()),
                        'last_month' => $query->whereDate('created_at', '>=',Carbon::now()->subMonth()),
                        default => $query
                    };
                }),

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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
