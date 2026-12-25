<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DoctorResource\Pages;
use App\Filament\Resources\DoctorResource\RelationManagers;
use App\Models\Doctor;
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
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\FileUpload;
use App\Models\SpecialtyCategory;
use Filament\Forms\Components\Select;


class DoctorResource extends Resource
{
    protected static ?string $model = Doctor::class;

    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';
    protected static ?string $navigationGroup = 'Doctors';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('Dr. Name')->required(),
                TextInput::make('email')->label('Email ID')->email()->nullable(),
                TextInput::make('phone')->label('Phone No.')->required(),
                TextInput::make('area_code')->label('Area Code')->nullable(),
                Textarea::make('address')->label('Full Address')->nullable(),
                Radio::make('gender')->options([
                    'Male' => 'Male',
                    'Female' => 'Female',
                    'Other' => 'Other',
                ])->required(),

                DatePicker::make('dob')->label('Date of Birth'),

                FileUpload::make('profile_photo')->label('Profile Photo')->directory('doctors/photos'),

                TextInput::make('qualification')->label('Qualification'),
                Select::make('specialty_id')
                        ->label('Specialization')
                        ->options(function () {
                            return SpecialtyCategory::with('specialties')->get()->mapWithKeys(function ($category) {
                                return [
                                    $category->icon . ' ' . $category->name => $category->specialties->pluck('name', 'id'),
                                ];
                            })->toArray();
                        })
                        ->searchable()
                        ->required(),
                TextInput::make('years_of_experience')->label('Years of Experience'),

                TextInput::make('medical_registration_no')->label('Medical Registration Number'),
                TextInput::make('registered_medical_council')->label('Registered Medical Council'),
                TextInput::make('languages_known')->label('Languages Known'),

                Textarea::make('about')->label('About Doctor'),
                Textarea::make('awards')->label('Awards & Recognitions'),
                Textarea::make('memberships')->label('Memberships'),
                Textarea::make('previous_hospitals')->label('Previous Hospitals/Clinics'),

                FileUpload::make('degree_certificate')->label('Degree Certificate')->directory('doctors/certificates'),
                FileUpload::make('medical_certificate')->label('Medical Registration Certificate')->directory('doctors/certificates'),
                FileUpload::make('id_proof')->label('ID Proof (Aadhaar/PAN)')->directory('doctors/id_proofs'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Dr. Name')->searchable(),
                TextColumn::make('email')->label('Email ID')->sortable(),
                TextColumn::make('phone')->label('Phone No.'),
                TextColumn::make('area_code')->label('Area Code')->searchable(),
                Tables\Columns\TextColumn::make('address')->label('Address')->html()->formatStateUsing(fn ($state) => nl2br(e($state)))->extraAttributes(['class' => 'whitespace-normal w-44']),
                TextColumn::make('specialty.name')->label('Specialization')->sortable()->searchable(),
                TextColumn::make('creator.name')->label('Created By')->sortable(),
                ToggleColumn::make('status')
                    ->label('Status')
                    ->sortable()
                    ->onIcon('heroicon-o-check-circle')
                    ->offIcon('heroicon-o-x-circle')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])

           ->headerActions([

            Action::make('exportExcel')
                ->label('Excel')
                ->icon('heroicon-s-document-arrow-down')
                ->action(function () {
                    return Excel::download(new DoctorsExport, 'doctors.xlsx');
                }),

            Action::make('exportCsv')
                ->label('CSV')
                ->icon('heroicon-s-document-arrow-down')
                ->action(function () {
                    return Excel::download(new DoctorsExport, 'doctors.csv', \Maatwebsite\Excel\Excel::CSV);
                }),

                Action::make('exportPdf')
                    ->label('PDF')
                    ->icon('heroicon-s-document-arrow-down')
                    ->action(function () {
                        $doctors = Doctor::all()->map(function ($doctor) {
                            foreach ($doctor->getAttributes() as $key => $value) {
                                if (is_string($value)) {
                                    $doctor->$key = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $value);
                                    $doctor->$key = mb_convert_encoding($doctor->$key, 'UTF-8', 'UTF-8');
                                }
                            }
                            return $doctor;
                        });

                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('filament.exports.doctors-pdf', compact('doctors'))
                            ->setPaper('a4', 'landscape')
                            ->setOptions([
                                'isRemoteEnabled' => true,
                                'isHtml5ParserEnabled' => true,
                                'defaultFont' => 'DejaVu Sans',
                            ]);

                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->stream();
                        }, 'doctors.pdf');
                    }),


                Action::make('print')
                    ->label('Print')
                    ->icon('heroicon-s-printer')
                    ->url(route('doctors.print'))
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
            'index' => Pages\ListDoctors::route('/'),
            'create' => Pages\CreateDoctor::route('/create'),
            'edit' => Pages\EditDoctor::route('/{record}/edit'),
        ];
    }
}
