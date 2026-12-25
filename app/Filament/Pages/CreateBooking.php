<?php

namespace App\Filament\Pages;

use App\Helpers\CountryHelper;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\BookingTestItem;
use App\Models\Client;
use App\Models\CollectionBoy;
use App\Models\CollectionCentre;
use App\Models\Doctor;
use App\Models\Lab;
use App\Models\LabTestMapping;
use App\Models\Package;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Payment;
use App\Models\Test;
use App\Services\UhidService;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class CreateBooking extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static string $view = 'filament.pages.booking';

    protected static ?string $navigationGroup = 'Booking Management';

    protected static ?string $navigationLabel = 'Create Bookings';

    protected static ?string $slug = 'booking';

    protected array $titleToGender = [
        'Mr.' => 'male',
        'Master' => 'male',
        'Master of' => 'male',

        'Mrs.' => 'female',
        'Miss' => 'female',
        'Ms.' => 'female',
        'Baby' => 'female',
        'Baby of' => 'female',

        'Dr.' => null,   // unknown, let user pick
        'Non' => null,   // unknown / other
    ];

    public function rules(): array
    {
        return [
            'new_patient.title' => 'required|string',
            'new_patient.first_name' => 'required|string|max:100',
            'new_patient.last_name' => 'required|string|max:100',
            'new_patient.dob' => 'required|date',
            'new_patient.gender' => 'required|in:male,female,other',
            'new_patient.mobile' => 'required|string|max:20',
            'new_patient.country' => 'nullable|string',
            'new_patient.state' => 'nullable|string',
            'new_patient.city' => 'nullable|string',
            'new_patient.pincode' => 'nullable|string|max:10',
            'new_patient.address' => 'nullable|string',
            // optional:
            'new_patient.middle_name' => 'nullable|string|max:100',
            'new_patient.alternate_mobile' => 'nullable|string|max:20',
            'new_patient.email' => 'nullable|email',
        ];
    }

    protected function extractMobileDigits(?string $query): ?string
    {
        if (blank($query)) {
            return null;
        }
        $digits = preg_replace('/[^0-9]/', '', (string) $query);
        if (empty($digits)) {
            return null;
        }
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return substr($digits, 2);
        }
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return substr($digits, 1);
        }
        if (strlen($digits) >= 7 && strlen($digits) <= 15) {
            return $digits;
        }

        return null;
    }

    public ?array $state = [];

    public array $searchResults = [];

    protected function calculateFinalPrice($mrp, $percent, $flat): float
    {
        $mrp = floatval($mrp);
        $percent = floatval($percent);
        $flat = floatval($flat);

        $final = $mrp;
        if ($percent > 0) {
            $final -= ($mrp * $percent / 100);
        }
        if ($flat > 0) {
            $final -= $flat;
        }

        return max($final, 0);
    }

    protected function calculateSubTotal($rows): float
    {
        if (! is_array($rows)) {
            $rows = [];
        }

        return collect($rows)->sum(fn ($row) => floatval($row['final_price'] ?? 0));
    }

    protected function updateSubTotal(callable $set, callable $get): void
    {
        // Sum of all per-test final prices
        $perTestTotal = collect($get('test_discounts') ?? [])
            ->sum(fn ($row) => floatval($row['final_price'] ?? 0));

        // Apply overall discount on top of per-test total
        $percent = floatval($get('discount_percent') ?? 0);
        $flat = floatval($get('discount_flat') ?? 0);

        $discounted = $perTestTotal;

        if ($percent > 0) {
            $discounted -= ($discounted * $percent / 100);
        }

        if ($flat > 0) {
            $discounted -= $flat;
        }

        $set('sub_total', max($discounted, 0));
    }

    // Get all repeater rows
    protected function getRepeaterRows(callable $get): array
    {
        return $get('test_discounts') ?? [];
    }

    public function mount(): void
    {
        $this->form->fill([
            'query' => null,
            'patient_id' => null,
            'register_new' => false,
            'billing_type' => 'cash',
            'existing_patient' => [
                'title' => null,
                'first_name' => null,
                'middle_name' => null,
                'last_name' => null,
                'dob' => null,
                'age' => null,
                'gender' => null,
                'mobile' => null,
                'alternate_mobile' => null,
                'email' => null,
                'country' => null,
                'state' => null,
                'city' => null,
                'pin_code' => null,
                'full_address' => null,
            ],
            'new_patient' => [
                'title' => null,
                'first_name' => null,
                'middle_name' => null,
                'last_name' => null,
                'age_input_method' => 'dob',
                'dob' => null,
                'age' => null,
                'age_unit' => 'Years',
                'gender' => null,
                'mobile' => null,
                'alternate_mobile' => null,
                'email' => null,
                'country' => 'India',
                'state' => null,
                'city' => null,
                'pin_code' => null,
                'full_address' => null,
            ],
        ]);
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Wizard::make([
                    // STEP 1: Search
                    Step::make('Search Patient')
                        ->schema([
                            Grid::make(12)->schema([
                                TextInput::make('query')
                                    ->label('Mobile / Name / UHID')
                                    ->columnSpan(8)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $digits = $this->extractMobileDigits($state);
                                        if (! empty($digits)) {
                                            $set('new_patient.mobile', $digits);
                                        }
                                    }),

                                Actions::make([
                                    Action::make('search')
                                        ->label('Search')
                                        ->action(function ($get, callable $set) {
                                            $q = trim((string) $get('query'));
                                            $this->searchResults = $this->runSearch($q);

                                            $digits = $this->extractMobileDigits($q);
                                            if (! empty($digits)) {
                                                $set('new_patient.mobile', $digits);
                                            }

                                            if (empty($this->searchResults)) {
                                                $set('register_new', true);
                                                Notification::make()
                                                    ->title('No patient found')
                                                    ->body('Switched to "Register New Patient". Mobile number prefilled.')
                                                    ->warning()
                                                    ->send();
                                            } else {
                                                Notification::make()
                                                    ->title('Matches found')
                                                    ->body(count($this->searchResults).' record(s)')
                                                    ->success()
                                                    ->send();

                                            }
                                        }),
                                ])->columnSpan(4),
                            ]),

                            Select::make('patient_id')
                                ->label('Select Patient')
                                ->options(fn () => $this->searchResults)
                                ->searchable()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    if (! $state) {
                                        $set('existing_patient_documents', []);

                                        return;
                                    }

                                    $patient = Patient::with('documents')->find($state);
                                    if (! $patient || ! $patient->documents) {
                                        $set('existing_patient_documents', []);

                                        return;
                                    }

                                    $set('existing_patient_documents', $patient->documents->map(fn ($doc) => [
                                        'name' => $doc->name ?? '',
                                        'file_path' => $doc->file_path ?? '',
                                        'uploaded_by' => $doc->uploaded_by ?? null,
                                    ])->toArray());
                                    if ($state) {
                                        $patient = Patient::find($state);
                                        if ($patient) {
                                            $set('existing_patient.title', $patient->title);
                                            $set('existing_patient.first_name', $patient->first_name);
                                            $set('existing_patient.middle_name', $patient->middle_name);
                                            $set('existing_patient.last_name', $patient->last_name);
                                            $set('existing_patient.dob', $patient->dob);
                                            $set('existing_patient.age', $patient->age);
                                            $set('existing_patient.gender', $patient->gender);
                                            $set('existing_patient.mobile', $patient->mobile);
                                            $set('existing_patient.alternate_mobile', $patient->alternate_mobile);
                                            $set('existing_patient.email', $patient->email);
                                            $set('existing_patient.country', $patient->country);
                                            $set('existing_patient.state', $patient->state);
                                            $set('existing_patient.city', $patient->city);
                                            $set('existing_patient.pin_code', $patient->pin_code);
                                            $set('existing_patient.full_address', $patient->full_address);

                                            // Also prefill new_patient.mobile for convenience
                                            $set('new_patient.mobile', $patient->mobile);
                                        }
                                    }
                                })
                                ->visible(fn () => ! empty($this->searchResults))
                                ->helperText('If multiple patients share the same mobile, select the correct one.')
                                ->native(false)
                                ->requiredWithout('register_new'),
                            Toggle::make('register_new')
                                ->label('Register New Patient')
                                ->inline(false)
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    if ($state) {
                                        $q = trim((string) $get('query'));
                                        $digits = $this->extractMobileDigits($q);
                                        if (! empty($digits)) {
                                            $set('new_patient.mobile', $digits);
                                        } elseif ($patientId = $get('patient_id')) {
                                            $patient = Patient::find($patientId);
                                            if ($patient && $patient->mobile) {
                                                $set('new_patient.mobile', $patient->mobile);
                                            }
                                        }
                                    }
                                })
                                ->helperText('Enable this if the patient is not found above.'),
                        ])
                        ->afterValidation(function (Get $get, Set $set) {
                            if (! $get('register_new') && ! $get('patient_id')) {
                                Notification::make()->title('Please select a patient or enable registration.')->danger()->send();
                                $this->halt();
                            }

                            if ($get('register_new')) {
                                $currentMobile = $get('new_patient.mobile');
                                $q = trim((string) $get('query'));
                                $digits = $this->extractMobileDigits($q);
                                if (empty($currentMobile)) {
                                    if (! empty($digits)) {
                                        $set('new_patient.mobile', $digits);
                                    } elseif ($patientId = $get('patient_id')) {
                                        $patient = Patient::find($patientId);
                                        if ($patient && $patient->mobile) {
                                            $set('new_patient.mobile', $patient->mobile);
                                        }
                                    }
                                }
                            }
                        }),

                    // STEP 2: Patient Registration (conditional)
                    Step::make('Patient Details')
                        ->schema([
                            // EXISTING PATIENT SECTION
                            Section::make('Existing Patient')
                                ->schema([
                                    Grid::make(12)->schema([
                                        TextInput::make('existing_patient.title')
                                            ->label('Title')->disabled()->columnSpan(2),

                                        TextInput::make('existing_patient.first_name')
                                            ->label('First Name')->disabled()->columnSpan(3),

                                        TextInput::make('existing_patient.middle_name')
                                            ->label('Middle Name')->disabled()->columnSpan(3),

                                        TextInput::make('existing_patient.last_name')
                                            ->label('Last Name')->disabled()->columnSpan(4),

                                        DatePicker::make('existing_patient.dob')
                                            ->label('Date of Birth')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.age')
                                            ->label('Age')->disabled()->columnSpan(2),

                                        Select::make('existing_patient.gender')
                                            ->label('Gender')
                                            ->options([
                                                'male' => 'Male',
                                                'female' => 'Female',
                                                'other' => 'Other',
                                            ])->disabled()->columnSpan(3),

                                        TextInput::make('existing_patient.mobile')
                                            ->label('Mobile')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.alternate_mobile')
                                            ->label('Alternate Mobile')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.email')
                                            ->label('Email')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.country')
                                            ->label('Country')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.state')
                                            ->label('State')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.city')
                                            ->label('City')->disabled()->columnSpan(4),

                                        TextInput::make('existing_patient.pin_code')
                                            ->label('Pin Code')->disabled()->columnSpan(4),

                                        Textarea::make('existing_patient.full_address')
                                            ->label('Full Address')->rows(2)->disabled()->columnSpanFull(),
                                    ]),

                                ])->visible(fn (callable $get) => ! $get('register_new')),

                            Section::make('Patient Documents')
                                ->schema([
                                    Placeholder::make('previous_documents')
                                        ->label('Previous Documents')
                                        ->content(function (callable $get, $livewire) {
                                            $patientId = $get('patient_id');
                                            if (! $patientId) {
                                                return new HtmlString('<p>No patient selected.</p>');
                                            }

                                            $patient = Patient::with('documents')->find($patientId);
                                            if (! $patient || $patient->documents->isEmpty()) {
                                                return new HtmlString('<p>No documents found.</p>');
                                            }

                                            $html = '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
                                            foreach ($patient->documents as $doc) {
                                                $uploader = $doc->uploaded_by_user?->name ?? 'System';
                                                $url = route('patient.documents.view', $doc->id);

                                                $html .= <<<HTML
											<div class="p-3 border rounded shadow-sm hover:shadow-md transition flex justify-between items-start">
											    <div>
											        <strong>{$doc->name}</strong><br>
											        <span class="text-sm text-gray-600">Uploaded by: {$uploader}</span><br>
											        <a href="{$url}" target="_blank" class="text-blue-600 hover:underline">View</a>
											    </div>
											    <button type="button" class="px-2 py-1 text-xs bg-red-600 text-white rounded"
											        wire:click="deleteDocument({$doc->id})">
											        Delete
											    </button>
											</div>
											HTML;
                                            }

                                            $html .= '</div>';

                                            return new HtmlString($html);
                                        })
                                        ->columnSpanFull(),

                                    Repeater::make('new_documents')
                                        ->label('Upload New Documents')
                                        ->schema([
                                            FileUpload::make('file')
                                                ->label('Select File')
                                                ->directory('private/patient_documents')
                                                ->required(),
                                            TextInput::make('name')
                                                ->label('File Name')
                                                ->required()
                                                ->maxLength(255),
                                        ])
                                        ->columns(2)
                                        ->createItemButtonLabel('Add Another Document')
                                        ->columnSpanFull(),
                                ])
                                ->columnSpanFull(),

                            // NEW PATIENT REGISTRATION SECTION
                            Section::make('New Patient Registration')
                                ->visible(fn (callable $get) => (bool) $get('register_new'))
                                ->schema([
                                    Grid::make(12)->schema([
                                        // Title
                                        Select::make('new_patient.title')
                                            ->label('Title')
                                            ->options([
                                                'Mr.' => 'Mr.',
                                                'Mrs.' => 'Mrs.',
                                                'Miss' => 'Miss',
                                                'Ms.' => 'Ms.',
                                                'Dr.' => 'Dr.',
                                                'Master' => 'Master',
                                                'Baby' => 'Baby',
                                                'Master of' => 'Master of',
                                                'Baby of' => 'Baby of',
                                                'Non' => 'Non',
                                            ])
                                            ->native(false)
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $map = [
                                                    'Mr.' => 'male',
                                                    'Mr' => 'male',
                                                    'Master' => 'male',
                                                    'Master of' => 'male',
                                                    'Mrs.' => 'female',
                                                    'Mrs' => 'female',
                                                    'Miss' => 'female',
                                                    'Ms.' => 'female',
                                                    'Ms' => 'female',
                                                    'Baby' => 'female',
                                                    'Baby of' => 'female',
                                                ];

                                                if (isset($map[$state])) {
                                                    $set('new_patient.gender', $map[$state]);
                                                }
                                            })
                                            ->requiredIf('register_new', true)
                                            ->columnSpan(3),

                                        // First Name
                                        TextInput::make('new_patient.first_name')
                                            ->label('First Name')
                                            ->requiredIf('register_new', true)
                                            ->columnSpan(3),

                                        // Middle Name
                                        TextInput::make('new_patient.middle_name')
                                            ->label('Middle Name')
                                            ->nullable()
                                            ->columnSpan(3),

                                        // Last Name
                                        TextInput::make('new_patient.last_name')
                                            ->label('Last Name')
                                            ->requiredIf('register_new', true)
                                            ->columnSpan(3),

                                        // DOB + Age Option
                                        // DOB + Age Option
                                        Select::make('new_patient.age_input_method')
                                            ->label('Age Input Type')
                                            ->options([
                                                'dob' => 'Date of Birth',
                                                'age' => 'Age',
                                            ])
                                            ->default('dob')
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                $set('new_patient.dob', null);
                                                $set('new_patient.age', null);
                                                $set('new_patient.age_unit', 'Years');
                                            })
                                            ->columnSpan(3),

                                        DatePicker::make('new_patient.dob')
                                            ->label('Date of Birth')
                                            ->live(onBlur: true)
                                            ->disabled(fn (Get $get) => $get('new_patient.age_input_method') === 'age')
                                            ->required(fn (Get $get) => (bool) $get('register_new') && $get('new_patient.age_input_method') === 'dob')
                                            ->dehydrated(true)
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                if ($state) {
                                                    $dob = Carbon::parse($state);
                                                    $now = now();
                                                    $years = (int) floor($dob->diffInYears($now));
                                                    if ($years > 0) {
                                                        $set('new_patient.age', $years);
                                                        $set('new_patient.age_unit', 'Years');
                                                    } else {
                                                        $months = (int) floor($dob->diffInMonths($now));
                                                        if ($months > 0) {
                                                            $set('new_patient.age', $months);
                                                            $set('new_patient.age_unit', 'Months');
                                                        } else {
                                                            $days = (int) floor($dob->diffInDays($now));
                                                            $set('new_patient.age', $days);
                                                            $set('new_patient.age_unit', 'Days');
                                                        }
                                                    }
                                                } else {
                                                    $set('new_patient.age', null);
                                                }
                                            })
                                            ->columnSpan(3),

                                        TextInput::make('new_patient.age')
                                            ->label('Age')
                                            ->numeric()
                                            ->live(onBlur: true)
                                            ->disabled(fn (Get $get) => $get('new_patient.age_input_method') === 'dob')
                                            ->required(fn (Get $get) => (bool) $get('register_new') && $get('new_patient.age_input_method') === 'age')
                                            ->dehydrated(true)
                                            ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                                if ($state !== null && $state !== '') {
                                                    $age = (int) floor((float) $state);
                                                    $unit = $get('new_patient.age_unit') ?? 'Years';
                                                    if ($unit === 'Years') {
                                                        $dob = now()->subYears($age)->format('Y-m-d');
                                                    } elseif ($unit === 'Months') {
                                                        $dob = now()->subMonths($age)->format('Y-m-d');
                                                    } else {
                                                        $dob = now()->subDays($age)->format('Y-m-d');
                                                    }
                                                    $set('new_patient.dob', $dob);
                                                    $set('new_patient.age', $age);
                                                } else {
                                                    $set('new_patient.dob', null);
                                                }
                                            })
                                            ->columnSpan(3),

                                        Select::make('new_patient.age_unit')
                                            ->label('Age Unit')
                                            ->options([
                                                'Years' => 'Years',
                                                'Months' => 'Months',
                                                'Days' => 'Days',
                                            ])
                                            ->default('Years')
                                            ->live()
                                            ->disabled(fn (Get $get) => $get('new_patient.age_input_method') === 'dob')
                                            ->dehydrated(true)
                                            ->afterStateUpdated(function ($state, callable $set, Get $get) {
                                                $ageVal = $get('new_patient.age');
                                                if ($ageVal !== null && $ageVal !== '') {
                                                    $age = (int) floor((float) $ageVal);
                                                    if ($state === 'Years') {
                                                        $dob = now()->subYears($age)->format('Y-m-d');
                                                    } elseif ($state === 'Months') {
                                                        $dob = now()->subMonths($age)->format('Y-m-d');
                                                    } else {
                                                        $dob = now()->subDays($age)->format('Y-m-d');
                                                    }
                                                    $set('new_patient.dob', $dob);
                                                    $set('new_patient.age', $age);
                                                }
                                            })
                                            ->columnSpan(3),

                                        Select::make('new_patient.gender')
                                            ->label('Gender')
                                            ->options([
                                                'male' => 'Male',
                                                'female' => 'Female',
                                                'other' => 'Other',
                                            ])
                                            ->native(false)
                                            ->live()
                                            ->requiredIf('register_new', true)
                                            ->columnSpan(3),

                                        TextInput::make('new_patient.mobile')
                                            ->label('Mobile')
                                            ->tel()->maxLength(20)
                                            ->live(onBlur: true)
                                            ->default(function (Get $get) {
                                                $digits = $this->extractMobileDigits($get('query'));
                                                if (! empty($digits)) {
                                                    return $digits;
                                                }
                                                if ($patientId = $get('patient_id')) {
                                                    return Patient::find($patientId)?->mobile;
                                                }

                                                return null;
                                            })
                                            ->requiredIf('register_new', true)
                                            ->columnSpan(3),

                                        // Alternate Mobile
                                        TextInput::make('new_patient.alternate_mobile')
                                            ->label('Alternate Mobile')
                                            ->tel()->maxLength(20)
                                            ->nullable()
                                            ->columnSpan(3),

                                        // Email
                                        TextInput::make('new_patient.email')
                                            ->label('Email')
                                            ->email()->nullable()
                                            ->columnSpan(6),

                                        // Country
                                        Select::make('new_patient.country')
                                            ->label('Country')
                                            ->options(CountryHelper::list())
                                            ->default('India')
                                            ->searchable()
                                            ->nullable()
                                            ->columnSpan(4),

                                        // State
                                        TextInput::make('new_patient.state')
                                            ->label('State')
                                            ->nullable()
                                            ->columnSpan(4),

                                        // City
                                        TextInput::make('new_patient.city')
                                            ->label('City')
                                            ->nullable()
                                            ->columnSpan(4),

                                        // Pin Code
                                        TextInput::make('new_patient.pincode')
                                            ->label('Pin Code')
                                            ->numeric()->maxLength(10)
                                            ->nullable()
                                            ->columnSpan(4),

                                        // Full Address
                                        Textarea::make('new_patient.address')
                                            ->label('Full Address')
                                            ->rows(2)
                                            ->nullable()
                                            ->columnSpanFull(),
                                    ]),
                                ]),
                        ])->afterValidation(function (Get $get, Set $set) {
                            if ($get('register_new')) {
                                $np = $get('new_patient');
                                $patientId = $get('patient_id');
                                $patient = null;

                                if ($patientId && $existing = Patient::find($patientId)) {
                                    $existing->update([
                                        'title' => $np['title'] ?? $existing->title,
                                        'first_name' => $np['first_name'] ?? $existing->first_name,
                                        'middle_name' => $np['middle_name'] ?? null,
                                        'last_name' => $np['last_name'] ?? $existing->last_name,
                                        'dob' => $np['dob'] ?? $existing->dob,
                                        'age' => $np['age'] ?? $existing->age,
                                        'gender' => $np['gender'] ?? $existing->gender,
                                        'mobile' => $np['mobile'] ?? $existing->mobile,
                                        'alternate_mobile' => $np['alternate_mobile'] ?? null,
                                        'email' => $np['email'] ?? null,
                                        'country' => $np['country'] ?? $existing->country,
                                        'state' => $np['state'] ?? $existing->state,
                                        'city' => $np['city'] ?? $existing->city,
                                        'pin_code' => $np['pincode'] ?? null,
                                        'full_address' => $np['address'] ?? null,
                                    ]);
                                    $patient = $existing;
                                } else {
                                    $patient = Patient::create([
                                        'uhid' => UhidService::generate(),
                                        'title' => $np['title'],
                                        'first_name' => $np['first_name'],
                                        'middle_name' => $np['middle_name'] ?? null,
                                        'last_name' => $np['last_name'],
                                        'dob' => $np['dob'],
                                        'age' => $np['age'],
                                        'gender' => $np['gender'],
                                        'mobile' => $np['mobile'],
                                        'alternate_mobile' => $np['alternate_mobile'] ?? null,
                                        'email' => $np['email'] ?? null,
                                        'country' => $np['country'],
                                        'state' => $np['state'],
                                        'city' => $np['city'],
                                        'pin_code' => $np['pincode'] ?? null,
                                        'full_address' => $np['address'] ?? null,
                                        'created_by' => auth()->id(),
                                    ]);
                                    $set('patient_id', $patient->id); // store for later steps
                                }

                                // Sync existing_patient fields
                                $set('existing_patient.title', $patient->title);
                                $set('existing_patient.first_name', $patient->first_name);
                                $set('existing_patient.middle_name', $patient->middle_name);
                                $set('existing_patient.last_name', $patient->last_name);
                                $set('existing_patient.dob', $patient->dob);
                                $set('existing_patient.age', $patient->age);
                                $set('existing_patient.gender', $patient->gender);
                                $set('existing_patient.mobile', $patient->mobile);
                                $set('existing_patient.alternate_mobile', $patient->alternate_mobile);
                                $set('existing_patient.email', $patient->email);
                                $set('existing_patient.country', $patient->country);
                                $set('existing_patient.state', $patient->state);
                                $set('existing_patient.city', $patient->city);
                                $set('existing_patient.pin_code', $patient->pin_code);
                                $set('existing_patient.full_address', $patient->full_address);

                                // Upload any new documents for this patient
                                $uploadedFiles = $get('new_documents') ?? [];
                                foreach ($uploadedFiles as $item) {
                                    $files = is_array($item['file']) ? $item['file'] : [$item['file']];
                                    $name = $item['name'] ?? 'Document';
                                    foreach ($files as $file) {
                                        if (! $file) {
                                            continue;
                                        }
                                        $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $name);
                                        $path = $file->storeAs('patient_documents', uniqid().'_'.$safeName);
                                        $patient->documents()->create([
                                            'name' => $name,
                                            'file_path' => str_replace('private/', '', $path),
                                            'uploaded_by' => auth()->id(),
                                        ]);
                                    }
                                }

                                Notification::make()
                                    ->title('Patient confirmed')
                                    ->body("Patient {$patient->first_name} {$patient->last_name} • Mobile: {$patient->mobile} • UHID: {$patient->uhid}")
                                    ->success()
                                    ->send();
                            }

                            if (! $get('register_new')) {
                                $patientId = $get('patient_id');
                                if ($patientId && $patient = Patient::find($patientId)) {

                                    $uploadedFiles = $get('new_documents') ?? [];

                                    foreach ($uploadedFiles as $item) {
                                        // Handle multiple files in a single repeater item
                                        $files = is_array($item['file']) ? $item['file'] : [$item['file']];
                                        $name = $item['name'];

                                        foreach ($files as $file) {
                                            if (! $file) {
                                                continue;
                                            }

                                            // sanitize file name
                                            $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $name);

                                            // store file
                                            $path = $file->storeAs('patient_documents', uniqid().'_'.$safeName);

                                            // save in database
                                            $patient->documents()->create([
                                                'name' => $name, // display name
                                                'file_path' => str_replace('private/', '', $path),
                                                'uploaded_by' => auth()->id(),
                                            ]);
                                        }
                                    }

                                    if (count($uploadedFiles)) {
                                        Notification::make()
                                            ->title('Documents uploaded')
                                            ->body(count($uploadedFiles).' document(s) saved successfully.')
                                            ->success()
                                            ->send();
                                    }
                                }
                            }

                        }),

                    // STEP 3: Select Services
                    Step::make('Select Services')
                        ->schema([
                            Grid::make(12)->schema([
                                Placeholder::make('patient_info_summary')
                                    ->label('Booked Patient Information')
                                    ->content(function (callable $get) {
                                        $patientId = $get('patient_id');
                                        if (! $patientId) {
                                            return new HtmlString('<div class="p-2 text-sm text-gray-500 bg-gray-50 rounded">No patient selected.</div>');
                                        }
                                        $patient = Patient::find($patientId);
                                        if (! $patient) {
                                            return new HtmlString('<div class="p-2 text-sm text-gray-500 bg-gray-50 rounded">Patient record not found.</div>');
                                        }
                                        $genderAge = trim(ucfirst($patient->gender ?? '') . ($patient->age ? " ({$patient->age} yrs)" : ''));

                                        return new HtmlString(
                                            "<div class='p-3 bg-blue-50 border border-blue-200 rounded-lg flex flex-wrap items-center justify-between gap-3 text-sm text-blue-900'>
                                                <div><strong>Name:</strong> {$patient->title} {$patient->first_name} {$patient->last_name}</div>
                                                <div><strong>UHID:</strong> <span class='font-mono font-bold text-blue-800'>{$patient->uhid}</span></div>
                                                <div><strong>Mobile:</strong> <span class='font-bold text-blue-800'>{$patient->mobile}</span></div>
                                                <div><strong>Details:</strong> " . ($genderAge ?: 'N/A') . "</div>
                                            </div>"
                                        );
                                    })
                                    ->columnSpanFull(),

                                // Lab Center
                                Select::make('lab_center_id')
                                    ->label('Lab Center')
                                    ->options(Lab::pluck('name', 'id')->toArray())
                                    ->searchable()
                                    ->native(false)
                                    ->reactive()
                                    ->required()
                                    ->rules(['required', 'integer', 'exists:labs,id'])
                                    ->validationMessages([
                                        'required' => 'Please select a Lab Center.',
                                        'exists' => 'The selected Lab Center is invalid.',
                                    ])
                                    ->columnSpan(6),

                                // Collection Centre
                                Select::make('Collection_center_id')
                                    ->label('Collection Center')
                                    ->options(CollectionCentre::pluck('centre_name', 'id'))
                                    ->searchable()
                                    ->columnSpan(6),

                                // Doctor
                                Select::make('doctor_id')
                                    ->label('Doctor Name')
                                    ->options(Doctor::pluck('name', 'id'))
                                    ->searchable()
                                    ->required()
                                    ->columnSpan(6),

                                // Client
                                Select::make('client_id')
                                    ->label('Client Name')
                                    ->options(Client::pluck('client_name', 'id'))
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        // If a client is selected, set billing_type to 'credit'
                                        if ($state) {
                                            $set('billing_type', 'credit');
                                        } else {
                                            // Optionally reset to 'cash' if no client
                                            $set('billing_type', 'cash');
                                        }
                                    })
                                    ->columnSpan(6),

                                // Billing Type
                                Select::make('billing_type')
                                    ->label('Billing Type')
                                    ->options([
                                        'cash' => 'Cash',
                                        'credit' => 'Credit',
                                    ])
                                    ->default('Credit')
                                    ->required()
                                    ->native(false)
                                    ->reactive()
                                    ->columnSpan(6),

                                // Collection Boy
                                Select::make('collection_boy_id')
                                    ->label('Collection Boy')
                                    ->options(CollectionBoy::pluck('full_name', 'id'))
                                    ->searchable()
                                    ->nullable()
                                    ->columnSpan(6),

                                // Upload Document
                                FileUpload::make('document')
                                    ->label('Upload Document')
                                    ->directory('booking-documents')
                                    ->multiple()
                                    ->downloadable()
                                    ->columnSpan(6),

                                // --- Select Type ---
                                CheckboxList::make('type')
                                    ->label('Select Type')
                                    ->options([
                                        'test' => 'Test',
                                        'package' => 'Package',
                                    ])
                                    ->columnSpan(6)
                                    ->reactive()
                                    ->required()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        // Reset selections whenever type changes
                                        $set('tests', []);
                                        $set('packages', []);
                                        $set('test_discounts', []);
                                        $set('sub_total', 0);
                                        $set('total_mrp', 0);
                                    }),

                                Group::make()
                                    ->schema([

                                        // --- TEST SELECT ---
                                        Select::make('tests')
                                            ->label('Select Tests')
                                            ->searchable()
                                            ->multiple()
                                            ->reactive()
                                            ->visible(fn (callable $get) => in_array('test', (array) $get('type') ?? []))
                                            ->options(function (callable $get) {
                                                $labId = $get('lab_center_id');
                                                if (! $labId) {
                                                    return [];
                                                }

                                                // return \App\Models\LabTestMapping::with('test')
                                                //     ->where('lab_id', $labId)
                                                //     ->get()
                                                //     ->mapWithKeys(fn($mapping) => [
                                                //         $mapping->test_id => $mapping->test->test_name . ' - ₹' . number_format($mapping->mrp_price, 2),
                                                //     ]);
                                                return LabTestMapping::with('test')
                                                    ->where('lab_id', $labId)
                                                    ->whereHas('test') // 👈 IMPORTANT
                                                    ->get()
                                                    ->mapWithKeys(fn ($mapping) => [
                                                        $mapping->test_id => $mapping->test->test_name.' - ₹'.number_format($mapping->mrp_price, 2),
                                                    ]);

                                            })
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                $labId = $get('lab_center_id');
                                                if (! $labId) {
                                                    $set('test_discounts', []);
                                                    $set('sub_total', 0);
                                                    $set('total_mrp', 0);

                                                    return;
                                                }

                                                // Rebuild only from currently selected tests
                                                $discounts = [];

                                                if (! empty($state)) {
                                                    $mappings = LabTestMapping::with('test')
                                                        ->where('lab_id', $labId)
                                                        ->whereIn('test_id', $state)
                                                        ->get();

                                                    foreach ($mappings as $mapping) {
                                                        $discounts[] = [
                                                            'type' => 'test',
                                                            'test_id' => $mapping->test_id,
                                                            'name' => $mapping->test->test_name,
                                                            'code' => $mapping->test->test_code,
                                                            'mrp' => $mapping->mrp_price,
                                                            'percent' => 0,
                                                            'flat' => 0,
                                                            'final_price' => $mapping->mrp_price,
                                                            'including_parameter' => is_array($mapping->test->including_parameter)
                                                                ? $mapping->test->including_parameter
                                                                : [$mapping->test->including_parameter],
                                                        ];
                                                    }
                                                }

                                                // Get any existing package discounts to preserve them
                                                $packageDiscounts = collect($get('test_discounts') ?? [])->where('type', 'package')->values()->toArray();

                                                // Combine package + current test discounts
                                                $allDiscounts = array_merge($packageDiscounts, $discounts);

                                                $set('test_discounts', $allDiscounts);
                                                $set('sub_total', collect($allDiscounts)->sum('final_price'));
                                                $set('total_mrp', collect($allDiscounts)->sum('mrp'));
                                            }),

                                        // --- PACKAGE SELECT ---
                                        Select::make('packages')
                                            ->label('Select Packages')
                                            ->searchable()
                                            ->multiple()
                                            ->reactive()
                                            ->visible(fn (callable $get) => in_array('package', (array) $get('type') ?? []))
                                            ->options(function (callable $get) {
                                                $labId = $get('lab_center_id');
                                                if (! $labId) {
                                                    return [];
                                                }

                                                return Package::whereIn('id', function ($query) use ($labId) {
                                                    $query->select('package_id')
                                                        ->from('package_mappings')
                                                        ->where('lab_id', $labId)
                                                        ->where('status', 1);
                                                })
                                                    ->pluck('package_name', 'id');
                                            })
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                $labId = $get('lab_center_id');
                                                if (! $labId) {
                                                    $set('test_discounts', []);
                                                    $set('sub_total', 0);
                                                    $set('total_mrp', 0);

                                                    return;
                                                }

                                                // Rebuild only from currently selected packages
                                                $discounts = [];

                                                if (! empty($state)) {
                                                    foreach ($state as $packageId) {
                                                        $pkg = Package::find($packageId);
                                                        if (! $pkg) {
                                                            continue;
                                                        }

                                                        $testIds = is_array($pkg->test_ids) ? $pkg->test_ids : json_decode($pkg->test_ids, true);
                                                        $testIds = $testIds ?? [];

                                                        $tests = Test::whereIn('id', $testIds)
                                                            ->get()
                                                            ->map(fn ($test) => [
                                                                'id' => $test->id,
                                                                'name' => $test->test_name,
                                                                'code' => $test->test_code,
                                                            ])
                                                            ->toArray();

                                                        $discounts[] = [
                                                            'type' => 'package',
                                                            'package_id' => $pkg->id,
                                                            'test_id' => null,
                                                            'name' => $pkg->package_name,
                                                            'code' => $pkg->package_code,
                                                            'mrp' => $pkg->mrp_price,
                                                            'percent' => 0,
                                                            'flat' => 0,
                                                            'final_price' => $pkg->mrp_price,
                                                            'including_parameter' => $tests,
                                                        ];
                                                    }
                                                }

                                                // Get any existing test discounts to preserve them
                                                $testDiscounts = collect($get('test_discounts') ?? [])->where('type', 'test')->values()->toArray();

                                                // Combine test + current package discounts
                                                $allDiscounts = array_merge($testDiscounts, $discounts);

                                                $set('test_discounts', $allDiscounts);
                                                $set('sub_total', collect($allDiscounts)->sum('final_price'));
                                                $set('total_mrp', collect($allDiscounts)->sum('mrp'));
                                            }),
                                    ])
                                    ->columnSpanFull(),

                                // --- Repeater for Selected Tests ---
                                Repeater::make('test_discounts')
                                    ->label('Selected Tests/packages Details')
                                    ->reactive()
                                    ->columns(6)
                                    ->schema([
                                        // Test Name with tooltip
                                        Placeholder::make('name')
                                            ->label('Name')
                                            ->content(function (callable $get) {
                                                $name = $get('name') ?? '';
                                                $params = $get('including_parameter') ?? [];
                                                $tooltip = (is_array($params) && count($params) > 0)
                                                    ? implode(', ', array_map(fn ($p) => $p['name'] ?? '', $params))
                                                    : 'No data available';

                                                return new HtmlString(
                                                    "<span x-data='{ open: false }' x-on:mouseenter='open = true' x-on:mouseleave='open = false' class='relative font-medium text-blue-700 cursor-help'>
								                        {$name}
								                        <span x-show='open' x-cloak class='absolute left-0 top-full mt-1 w-max max-w-xs bg-gray-800 text-white text-sm rounded px-2 py-1 shadow-lg z-50'>
								                            {$tooltip}
								                        </span>
								                    </span>"
                                                );
                                            })
                                            ->dehydrated(false),

                                        TextInput::make('code')->label('Code')->disabled()->dehydrated(false),
                                        TextInput::make('mrp')->label('MRP')->disabled()->dehydrated(false),
                                        TextInput::make('percent')->label('% Discount')->numeric()->live(onBlur: true),
                                        TextInput::make('flat')->label('Flat Discount')->numeric()->live(onBlur: true),
                                        TextInput::make('final_price')->label('Final Price')->numeric()->disabled()->dehydrated(false)->suffix('₹'),
                                    ])
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $subTotal = 0;
                                        $totalMrp = 0;
                                        $selectedTestIds = [];

                                        foreach ($state as $index => $row) {
                                            $mrp = floatval($row['mrp'] ?? 0);
                                            $percent = floatval($row['percent'] ?? 0);
                                            $flat = floatval($row['flat'] ?? 0);

                                            $finalPrice = max($mrp - ($mrp * $percent / 100) - $flat, 0);
                                            $set("test_discounts.$index.final_price", $finalPrice);

                                            $subTotal += $finalPrice;
                                            $totalMrp += $mrp;   // <-- add this line

                                            if (isset($row['test_id'])) {
                                                $selectedTestIds[] = $row['test_id'];
                                            }
                                        }

                                        // Apply overall discount on top of per-test total
                                        $overallPercent = floatval($get('discount_percent') ?? 0);
                                        $overallFlat = floatval($get('discount_flat') ?? 0);

                                        $discounted = $subTotal;

                                        if ($overallPercent > 0) {
                                            $discounted -= ($discounted * $overallPercent / 100);
                                        }

                                        if ($overallFlat > 0) {
                                            $discounted -= $overallFlat;
                                        }

                                        // Update subtotal
                                        $set('sub_total', max($discounted, 0));

                                        // Update total MRP whenever rows change
                                        $set('total_mrp', $totalMrp);   // <-- add this line

                                        // Sync selected tests back to Select field
                                        $set('tests', $selectedTestIds);
                                    })->columnSpanFull(),

                                TextInput::make('total_mrp')
                                    ->label('Total MRP')
                                    ->disabled()
                                    ->numeric()
                                    ->default(0)->columnSpan(3),

                                TextInput::make('discount_percent')
                                    ->label('Overall Discount (%)')
                                    ->numeric()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, $set, $get) => $this->updateSubTotal($set, $get))->columnSpan(3),

                                TextInput::make('discount_flat')
                                    ->label('Overall Flat Discount (₹)')
                                    ->numeric()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, $set, $get) => $this->updateSubTotal($set, $get))->columnSpan(3),

                                // Sub Total (After Discount)
                                TextInput::make('sub_total')
                                    ->label('Sub Total (After Discount)')
                                    ->disabled()
                                    ->reactive()
                                    ->dehydrated(false)
                                    ->suffix('₹')
                                    ->default(0)
                                    ->columnSpan(3),

                                // Discount Note
                                Textarea::make('discount_note')
                                    ->label('Discount Note')
                                   // ->rows(2)
                                    ->nullable()
                                    ->columnSpan(12),

                                // Payment Type
                                Repeater::make('payments')
                                    ->label('Payments')
                                    ->columns(12)
                                    ->schema([
                                        Select::make('payment_type')
                                            ->label('Payment Type')
                                            ->options(function (callable $get) {
                                                $allOptions = [
                                                    'cash' => 'Cash',
                                                    'card' => 'Card',
                                                    'cheque' => 'Cheque',
                                                    'internal_adjustment' => 'Internal Adjustment',
                                                    'neft' => 'NEFT',
                                                    'paytm' => 'Paytm',
                                                    'phonepe' => 'PhonePe',
                                                    'google_pay' => 'Google Pay',
                                                    'upi_collection' => 'UPI Collection',
                                                    'upi_qr_collection' => 'UPI QR Collection',
                                                ];

                                                // get all selected payments in repeater
                                                $selectedPayments = collect($get('../../payments') ?? [])
                                                    ->pluck('payment_type')
                                                    ->filter()
                                                    ->toArray();

                                                // current row value should still be available
                                                $current = $get('payment_type');
                                                if ($current) {
                                                    $selectedPayments = array_diff($selectedPayments, [$current]);
                                                }

                                                return collect($allOptions)
                                                    ->reject(fn ($label, $key) => in_array($key, $selectedPayments))
                                                    ->toArray();
                                            })
                                            // ->requiredIf('billing_type', 'cash')
                                            ->minItems(1)
                                            ->required()
                                            ->reactive()
                                            ->dehydrated(true)
                                            ->columnSpan(3),

                                        TextInput::make('amount')
                                            ->label('Amount')
                                            ->numeric()
                                            ->dehydrated(true)
                                            ->required()
                                            // ->requiredIf('billing_type', 'cash')
                                            ->reactive()
                                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                                // Recalculate total paid when any amount changes
                                                $totalPaid = collect($get('payments') ?? [])
                                                    ->sum(fn ($row) => floatval($row['amount'] ?? 0));
                                                $set('total_paid', $totalPaid);
                                            })
                                            ->columnSpan(3),

                                        TextInput::make('transaction_id')
                                            ->label('Transaction ID')
                                            ->hidden(fn (callable $get) => $get('payment_type') === 'cash')
                                            ->columnSpan(3),

                                        // ✅ Show Sub Total, Paid till now, Current Payment, Remaining
                                        Placeholder::make('remaining_amount')
                                            ->label('Remaining Amount')
                                            ->content(function (callable $get, $state) {
                                                $subtotal = (float) ($get('../../sub_total') ?? 0);
                                                $payments = $get('../../payments') ?? [];
                                                $totalPaid = collect($payments)->sum(fn ($row) => floatval($row['amount'] ?? 0));
                                                $remaining = $subtotal - $totalPaid;

                                                $currentType = $get('payment_type') ?? 'Not Selected';
                                                $currentAmount = (float) ($get('amount') ?? 0);

                                                return new HtmlString(
                                                    "<div class='space-y-1'>
									            
									            <div class='text-red-600 font-semibold'>₹".number_format(max($remaining, 0), 2).'</div>
									        </div>'
                                                );
                                            })

                                            ->columnSpan(3)
                                            ->reactive()
                                            ->extraAttributes(['class' => 'text-lg font-bold text-primary']),

                                        Textarea::make('payment_remarks')
                                            ->label('Payment Remarks')
                                            ->rows(2)
                                            ->hidden(fn (callable $get) => $get('payment_type') === 'cash')
                                            ->columnSpanFull(),
                                    ])
                                    ->minItems(1)
                                    ->columnSpanFull()
                                    ->reactive()
                                    ->required()
                                    ->hidden(fn (callable $get) => $get('billing_type') === 'credit'),

                            ]),

                            Actions::make([
                                Action::make('save_booking')
                                    ->label('Save Booking')
                                    ->color('success')
                                    ->icon('heroicon-o-check')
                                    ->action(function (Get $get) {
                                        $data = $get();

                                        $patientId = $get('patient_id');

                                        // ✅ Ensure patient_id exists from Step 2
                                        $patientId = $data['patient_id'] ?? null;
                                        if (! $patientId) {
                                            Notification::make()
                                                ->title('Patient missing')
                                                ->body('Please select or register a patient before saving booking.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        // ✅ Check lab center
                                        if (empty($data['lab_center_id'])) {
                                            Notification::make()
                                                ->title('Lab Center missing')
                                                ->body('Please select a Lab Center before saving booking.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        // ✅ Check doctor
                                        if (empty($data['doctor_id'])) {
                                            Notification::make()
                                                ->title('Doctor missing')
                                                ->body('Please select a Doctor before saving booking.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        // ✅ Check doctor
                                        if (empty($data['billing_type'])) {
                                            Notification::make()
                                                ->title('Billing missing')
                                                ->body('Please select a Billing Type before saving booking.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        // ✅ Check Test / Package
                                        if (empty($data['tests']) && empty($data['packages'])) {
                                            Notification::make()
                                                ->title('Test / Package missing')
                                                ->body('Please select at least one Test or Package before saving booking.')
                                                ->danger()
                                                ->send();

                                            return;
                                        }

                                        // ✅ Conditional Payment Check
                                        $billingType = $data['billing_type'] ?? null;

                                        if ($billingType === 'cash') {
                                            $payments = collect($data['payments'] ?? [])
                                                ->filter(fn ($row) => ! empty($row['payment_type']) && ! empty($row['amount']))
                                                ->values()
                                                ->toArray();

                                            if (empty($payments)) {
                                                Notification::make()
                                                    ->title('Payment missing')
                                                    ->body('At least one payment is required for cash billing before saving booking.')
                                                    ->danger()
                                                    ->send();

                                                return;
                                            }

                                            // Calculate remaining amount
                                            $subTotal = (float) ($data['sub_total'] ?? 0);
                                            $totalPaid = collect($payments)->sum(fn ($row) => floatval($row['amount'] ?? 0));
                                            $remaining = $subTotal - $totalPaid;

                                            // Check for overpayment
                                            if ($totalPaid > $subTotal) {
                                                Notification::make()
                                                    ->title('Overpayment Detected')
                                                    ->body('Total payment (₹'.number_format($totalPaid, 2).') exceeds Sub Total (₹'.number_format($subTotal, 2).'). Please correct the amount before saving.')
                                                    ->danger()
                                                    ->send();

                                                return;
                                            }

                                            // Check for underpayment
                                            if ($remaining > 0) {
                                                Notification::make()
                                                    ->title('Incomplete Payment')
                                                    ->body('Remaining amount is ₹'.number_format($remaining, 2).'. Please complete the payment before saving.')
                                                    ->danger()
                                                    ->send();

                                                return;
                                            }

                                            // Save cleaned payments back to data
                                            $data['payments'] = $payments;
                                        } else {
                                            // Not cash → just save booking, can skip payments
                                            $data['payments'] = []; // optional, or keep whatever user entered
                                        }

                                        // Merge patient_id before saving
                                        $data['patient_id'] = $patientId;

                                        // Save booking
                                        $booking = $this->createBooking($data);

                                        // Send email
                                        if ($booking->patient && $booking->patient->email) {
                                            Mail::to($booking->patient->email)
                                                ->send(new BookingConfirmationMail($booking));
                                        }

                                        // Data saved
                                        Notification::make()
                                            ->title("Booking has been saved successfully for Patient ID: $booking->patient_id")
                                            ->body('Click the button below to print the bill.')
                                            ->success()
                                            ->persistent() // won't auto-dismiss
                                            ->actions([
                                                \Filament\Notifications\Actions\Action::make('print')
                                                    ->label('🖨 Print Bill')
                                                    ->url(route('bookings.print', $booking->id))
                                                    ->openUrlInNewTab(),
                                            ])
                                            ->send();

                                        //  Refresh the same page
                                        return redirect(request()->header('Referer'));

                                    }),

                            ])->columnSpanFull(),
                        ]),

                ])->submitAction(false)
                    ->nextAction(fn (Action $action) => $action->label('Next')->icon('heroicon-m-arrow-right'))
                    ->previousAction(fn (Action $action) => $action->label('Back')->icon('heroicon-m-arrow-left')),
            ])
            ->statePath('state');

    }

    // ---------- Helpers ----------

    public function createBooking(array $data)
    {
        $monthYear = now()->format('my');
        $documentPaths = null;
        if (! empty($data['document'])) {
            $documentPaths = [];
            foreach ($data['document'] as $file) {
                // $file is a TemporaryUploadedFile object
                $documentPaths[] = $file->store('booking-documents'); // store and return path
            }
        }

        $booking = Booking::create([
            'patient_id' => $data['patient_id'],
            'lab_center_id' => $data['lab_center_id'],
            'Collection_center_id' => $data['Collection_center_id'],
            'doctor_id' => $data['doctor_id'],
            'client_id' => $data['client_id'],
            'collection_boy_id' => $data['collection_boy_id'],
            'billing_type' => $data['billing_type'],
            'document_path' => $documentPaths,
            'total_mrp' => $data['total_mrp'] ?? 0,
            'discount_percent' => floatval($data['discount_percent'] ?? 0),
            'discount_flat' => floatval($data['discount_flat'] ?? 0),
            'sub_total' => floatval($data['sub_total'] ?? 0),
            'discount_note' => $data['discount_note'],
            'order_id' => $monthYear.rand(1000, 9999),
            'created_by' => auth()->id(),
        ]);

        // Save test/package details
        foreach ($data['test_discounts'] ?? [] as $row) {
            if (($row['type'] ?? '') === 'package') {
                // This is a package
                $bookingTest = $booking->bookingTests()->create([
                    'type' => 'package',
                    'package_id' => $row['package_id'], // the package id
                    'test_id' => null,
                    'mrp' => floatval($row['mrp'] ?? 0),
                    'percent' => floatval($row['percent'] ?? 0),
                    'flat' => floatval($row['flat'] ?? 0),
                    'final_price' => floatval($row['final_price']),
                ]);

                // ✅ Now create BookingTestItem rows for each test in the package
                $package = Package::find($row['package_id']);

                if ($package) {
                    $testIds = is_array($package->test_ids)
                        ? $package->test_ids
                        : json_decode($package->test_ids ?? '[]', true);

                    foreach ($testIds as $testId) {
                        $test = Test::find($testId);

                        if ($test) {
                            $bookingTest->items()->create([
                                'test_id' => $test->id,
                            ]);
                        }
                    }
                }

            } else {
                // Individual test
                $booking->bookingTests()->create([
                    'type' => 'test',
                    'test_id' => $row['test_id'],
                    'package_id' => null,
                    'mrp' => floatval($row['mrp'] ?? 0),
                    'percent' => floatval($row['percent'] ?? 0),
                    'flat' => floatval($row['flat'] ?? 0),
                    'final_price' => floatval($row['final_price']),
                    'test_status' => 'Pending',
                    'sample_status' => 'Not Collected',
                    'priority' => 'Normal',
                ]);
            }
        }

        // Save Payments (new table)
        foreach ($data['payments'] ?? [] as $payment) {
            $booking->payments()->create([
                'payment_type' => $payment['payment_type'] ?? null,
                'receipt_number' => $monthYear.rand(1000, 9999),
                'amount' => $payment['amount'] ?? 0,
                'transaction_id' => $payment['transaction_id'] ?? null,
                'payment_remarks' => $payment['payment_remarks'] ?? null,
            ]);
        }

        return $booking;
    }

    protected function runSearch(?string $q): array
    {
        if (blank($q)) {
            return [];
        }
        $patients = Patient::query()
            ->when($q, function ($query, $q) {
                $query->where('mobile', 'like', "%{$q}%")
                    ->orWhere('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%")
                    ->orWhere('uhid', 'like', "%{$q}%");
            })
            ->orderBy('first_name')
            ->limit(50)
            ->get(['id', 'first_name', 'last_name', 'uhid', 'mobile', 'age', 'gender']);
        $out = [];
        foreach ($patients as $p) {
            $out[$p->id] = sprintf(
                '%s %s • %s • %s • %s • %s',
                $p->first_name,
                $p->last_name, // ✅ show last name
                $p->uhid,
                $p->mobile,
                $p->age ? $p->age.' yrs' : 'N/A',
                ucfirst($p->gender ?? 'N/A')
            );
        }

        return $out;
    }

    protected function allPatientsOptions(): array
    {
        return Patient::query()
            ->orderBy('first_name')
            ->limit(100)
            ->get()
            ->pluck('first_name', 'id')
            ->toArray();
    }

    /**
     * Return numeric total of offer prices for given lab and selected test IDs.
     *
     * @param  int|null  $labPanelId
     * @param  array|string|null  $selectedTests
     */
    public function calculateTotal($labPanelId, $selectedTests): float
    {
        // normalize tests input
        $tests = [];
        if (is_array($selectedTests)) {
            $tests = $selectedTests;
        } elseif (is_string($selectedTests) && $selectedTests !== '') {
            $decoded = json_decode($selectedTests, true);
            $tests = is_array($decoded) ? $decoded : [$selectedTests];
        }

        // keep only integers and unique ids
        $tests = array_values(array_unique(array_filter(array_map('intval', $tests))));

        if (empty($tests) || empty($labPanelId)) {
            return 0.0;
        }

        // sum only mappings for the selected lab_center_id
        $sum = (float) LabTestMapping::where('lab_id', $labPanelId)
            ->whereIn('test_id', $tests)
            ->sum('mrp_price');

        return $sum;
    }

    /** Format numeric amount as currency string for display */
    protected function formatCurrency($amount): string
    {
        return '₹'.number_format((float) $amount, 2, '.', '');
    }

    protected function unformatCurrency($value)
    {
        return (float) str_replace(['₹', ','], '', $value);
    }

    public function deleteDocument($id)
    {
        $document = PatientDocument::find($id);

        if (! $document) {
            Notification::make()
                ->title('Document not found')
                ->danger()
                ->send();

            return;
        }

        // Delete the file from storage if exists
        if ($document->file && Storage::exists($document->file)) {
            Storage::delete($document->file);
        }

        $document->delete();

        Notification::make()
            ->title('Document deleted successfully')
            ->success()
            ->send();

        // 🔄 Refresh form to reflect changes
        $this->dispatch('$refresh');
    }
}
