<?php

namespace App\Filament\Pages;

use App\Helpers\CountryHelper;
use App\Models\Appointment;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Test;
use App\Services\AppointmentEmailService;
use App\Services\PaymentService;
use App\Services\UhidService;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

class BookAppointment extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static string $view = 'filament.pages.book-appointment';

    protected static ?string $navigationGroup = 'Appointments';

    protected static ?string $navigationLabel = 'Book Appointment';

    protected static ?string $slug = 'book-appointment';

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

    protected function getUpcomingAppointments(int $patientId)
    {
        return Appointment::query()
            ->where('patient_id', $patientId)
            ->whereHas('items', function ($q) {
                $q->whereDate('preferred_date', '>=', now()->toDateString());
            })
            ->with(['items' => function ($q) {
                $q->orderBy('preferred_date')->orderBy('preferred_time');
            },
                'items.test',
                'items.package',
            ])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    protected function getPastAppointments(int $patientId)
    {
        return Appointment::query()
            ->where('patient_id', $patientId)
            ->whereHas('items', function ($q) {
                $q->whereDate('preferred_date', '<', now()->toDateString());
            })
            ->with([
                'items' => function ($q) {
                    $q->orderByDesc('preferred_date')->orderByDesc('preferred_time');
                },
                'items.test',
                'items.package',
            ])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    protected function formatAppointments($appointments, string $mode = 'upcoming')
    {
        return new HtmlString(
            $appointments->map(function ($a) use ($mode) {
                // Filter items depending on mode
                $items = $a->items->filter(function ($it) use ($mode) {
                    if (! $it->preferred_date) {
                        return false;
                    }

                    return $mode === 'upcoming'
                        ? $it->preferred_date->isFuture()
                        : $it->preferred_date->isPast();
                });

                if ($items->isEmpty()) {
                    return 'noTHING'; // skip if no matching items
                }

                // Format each item
                $lines = $items->map(function ($it) {
                    $d = optional($it->preferred_date)->format('d M Y') ?? '—';
                    $t = $it->preferred_time ? Carbon::parse($it->preferred_time)->format('h:i A') : '—';
                    $vt = $it->visit_type ? ucfirst($it->visit_type) : 'N/A';

                    if ($it->item_type === 'test') {
                        $name = $it->test?->test_name ?? "Test #{$it->item_id}";
                        $label = 'Test';
                    } else {
                        $name = $it->package?->package_name ?? "Package #{$it->item_id}";
                        $label = 'Package';
                    }

                    return "• {$label}: {$name} on {$d} at {$t} ({$vt})";
                })->implode('<br>');

                return sprintf(
                    "<div class='mb-2'>
	                    <div><strong>%s</strong> (%s) — Status: %s</div>
	                    %s
	                </div>",
                    ucfirst($a->appointment_type),
                    $a->location ?? 'N/A',
                    ucfirst($a->appointment_status ?? 'pending'),
                    $lines
                );
            })->filter()->implode('<br>')
        );
    }

    public function setLab($labId)
    {
        $this->form->fill([
            'appointment.lab_id' => $labId,
        ]);
    }

    public function selectLab($labId): void
    {
        $current = data_get($this->state, 'appointment.lab_id');

        if ($current === $labId) {
            // Deselect if same lab is clicked again
            data_set($this->state, 'appointment.lab_id', null);
        } else {
            // Select new lab
            data_set($this->state, 'appointment.lab_id', $labId);
        }

        $this->recalculateTotal();
    }

    public ?array $appointment = [];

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

    // Runtime state holders
    public ?array $state = [];

    public array $searchResults = []; // [id => "Name • UHID • Mobile"]

    public function mount(): void
    {
        $this->form->fill([
            'query' => null,
            'patient_id' => null,
            'register_new' => false,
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
            'appointment' => [
                'appointment_type' => 'lab_test',
                'location' => null,
                'items_test_ids' => [],
                'items_package_ids' => [],
                'lab_id' => null,
                'home_sample_collection' => false,
                'special_instructions' => null,
                'total_price' => 0,
                'payment_method' => null,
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

                            Tabs::make('AppointmentsTabs')
                                ->visible(fn (callable $get) => ! $get('register_new') && filled($get('patient_id')))
                                ->tabs([
                                    Tab::make('Upcoming Appointments')
                                        ->schema([
                                            Placeholder::make('upcoming_appointments')
                                                ->label('Upcoming Appointments')
                                                ->content(fn (callable $get) => $this->formatAppointments($this->getUpcomingAppointments($get('patient_id')), 'upcoming')),
                                        ]),
                                    Tab::make('Past Appointments')
                                        ->schema([
                                            Placeholder::make('past_appointments')
                                                ->label('Past Appointments')
                                                ->content(fn (callable $get) => $this->formatAppointments($this->getPastAppointments($get('patient_id')), 'past')),
                                        ]),
                                ]),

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

                                Notification::make()
                                    ->title('Patient confirmed')
                                    ->body("Patient {$patient->first_name} {$patient->last_name} • Mobile: {$patient->mobile} • UHID: {$patient->uhid}")
                                    ->success()
                                    ->send();
                            }
                        }),

                    // STEP 3: Select Services (Modified)
                    Step::make('Select Services')
                        ->schema([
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

                            Grid::make(12) // 🔹 create a grid
                                   ->schema([
                                       // 1️⃣ Appointment Type
                                       Select::make('appointment.appointment_type')
                                           ->label('Appointment Type')
                                           ->options([
                                               'lab_test' => 'Lab Test',
                                               'health_package' => 'Health Package',
                                           ])
                                           ->reactive()
                                           ->afterStateUpdated(function ($state, callable $set) {
                                               $set('appointment.items_test_ids', []);
                                               $set('appointment.items_package_ids', []);
                                               $set('appointment.lab_id', null);
                                               $set('appointment.total_price', 0);
                                           })
                                           ->required()
                                           ->columnSpan(6), // ⬅️ half width

                                       // 2️⃣ Location
                                       TextInput::make('appointment.location')
                                           ->label('Location')
                                           ->placeholder('Enter City / Area / Pin Code')
                                           ->reactive()
                                           ->afterStateUpdated(fn ($state, $set) => $set('appointment.lab_id', null))
                                           ->required()
                                           ->columnSpan(6), // ⬅️ half width
                                   ]),

                               // 3️⃣ Select Tests (only for Lab Test)
                               Select::make('appointment.items_test_ids')
                                   ->label('Select Test(s)')
                                   ->multiple()
                                   ->searchable()
                                   ->reactive()
                                   ->visible(fn (callable $get) => $get('appointment.appointment_type') === 'lab_test')
                                   ->options(fn () => \DB::table('tests')->where('status', 1)->pluck('test_name', 'id'))
                                   ->afterStateUpdated(fn ($state, $set) => $set('appointment.lab_id', null))
                                   ->requiredIf('appointment.appointment_type', 'lab_test'),

                               // 4️⃣ Select Packages (only for Health Package)
                               Select::make('appointment.items_package_ids')
                                   ->label('Select Health Package(s)')
                                   ->multiple()
                                   ->searchable()
                                   ->reactive()
                                   ->visible(fn (callable $get) => $get('appointment.appointment_type') === 'health_package')
                                   ->options(fn () => \DB::table('packages')->where('status', 1)->pluck('package_name', 'id'))
                                   ->afterStateUpdated(fn ($state, $set) => $set('appointment.lab_id', null))
                                   ->requiredIf('appointment.appointment_type', 'health_package'),

                               // 5️⃣ Hidden field for selected lab
                               Hidden::make('appointment.lab_id')
                                   ->reactive()
                                   ->required(fn (callable $get) => in_array($get('appointment.appointment_type'), ['lab_test', 'health_package'])),

                               // 6️⃣ Available Labs View
                               ViewField::make('availableLabs')
                                   ->label(false)
                                   ->visible(fn (callable $get) => in_array($get('appointment.appointment_type'), ['lab_test', 'health_package']))
                                   ->view('filament.components.available-labs', function ($get) {
                                       return [
                                           'appointment_type' => $get('appointment.appointment_type'),
                                           'location' => $get('appointment.location'),
                                           'items_test_ids' => $get('appointment.items_test_ids'),
                                           'items_package_ids' => $get('appointment.items_package_ids'),
                                           'selected_lab_id' => $get('appointment.lab_id'),
                                           'appointment' => $get('appointment'),
                                       ];
                                   }),
                           ]),

                    // STEP 4: Appointment Details (Per Test + Lab info)
                    Step::make('Appointment Details')
                        ->schema([
                            Section::make('Selected Lab')
                                   ->schema([
                                       Placeholder::make('labDetails')
                                           ->label(false)
                                           ->content(function (Get $get) {
                                               $labId = $get('appointment.lab_id');
                                               if (! $labId) {
                                                   return new HtmlString('<div class="text-center text-gray-500">No lab selected.</div>');
                                               }

                                               $lab = \DB::table('labs')->find($labId);
                                               if (! $lab) {
                                                   return new HtmlString('<div class="text-center text-red-500">Lab not found.</div>');
                                               }

                                               return new HtmlString("
						            <div class='text-center'>
						                <div class='text-2xl font-bold text-gray-900 mb-2'>{$lab->name}</div>
						                <div class='flex justify-center items-center text-sm text-gray-600'>
						                    <span class='mr-1 text-red-500'>📍</span>
						                    {$lab->address}, {$lab->city} - {$lab->pincode}
						                </div>
						            </div>
						        ");
                                           })
                                           ->columnSpanFull()
                                           ->extraAttributes([
                                               'class' => 'p-6 bg-gray-50 rounded-lg shadow-md',
                                           ]),
                                   ]),

                            Section::make('Test / Package Details')
                                   ->schema(function (Get $get) {
                                       $labId = $get('appointment.lab_id');
                                       $testIds = $get('appointment.items_test_ids') ?? [];
                                       $packageIds = $get('appointment.items_package_ids') ?? [];
                                       if (! $labId) {
                                           return [
                                               Placeholder::make('noLab')
                                                   ->content('Please select a lab to see details.')
                                                   ->columnSpanFull(),
                                           ];
                                       }
                                       $items = collect();
                                       // 🔹 Show individual tests (if selected)
                                       if (! empty($testIds)) {
                                           $tests = \DB::table('lab_test_mappings')
                                               ->join('tests', 'lab_test_mappings.test_id', '=', 'tests.id')
                                               ->where('lab_test_mappings.lab_id', $labId)
                                               ->whereIn('tests.id', $testIds)
                                               ->select('tests.id',
                                                   'tests.test_name',
                                                   'lab_test_mappings.mrp_price',
                                                   'lab_test_mappings.offer_price',
                                                   'lab_test_mappings.service_type'
                                               )
                                               ->get();
                                           foreach ($tests as $test) {
                                               $options = [];
                                               if ($test->service_type === 'Lab Visit' || $test->service_type === 'Both') {
                                                   $options['lab'] = 'Lab Visit';
                                               }
                                               if ($test->service_type === 'Home Visit' || $test->service_type === 'Both') {
                                                   $options['home'] = 'Home Visit';
                                               }

                                               $items->push([
                                                   'id' => "test-{$test->id}",
                                                   'name' => $test->test_name,
                                                   'price' => $test->offer_price,
                                                   'mrp' => $test->mrp_price,
                                                   'type' => 'test',
                                                   'options' => $options,
                                               ]);
                                           }
                                       }
                                       // 🔹 Show packages as a whole (don’t expand into test_ids)
                                       if (! empty($packageIds)) {
                                           $packages = \DB::table('package_mappings')
                                               ->join('packages', 'package_mappings.package_id', '=', 'packages.id')
                                               ->where('package_mappings.lab_id', $labId)
                                               ->whereIn('packages.id', $packageIds)
                                               ->select(
                                                   'packages.id',
                                                   'packages.package_name',
                                                   'packages.mrp_price',
                                                   'packages.offer_price',
                                                   'package_mappings.service_type'
                                               )
                                               ->get();
                                           foreach ($packages as $package) {
                                               $options = [];
                                               if ($package->service_type === 'Lab Visit' || $package->service_type === 'Both') {
                                                   $options['lab'] = 'Lab Visit';
                                               }
                                               if ($package->service_type === 'Home Visit' || $package->service_type === 'Both') {
                                                   $options['home'] = 'Home Visit';
                                               }

                                               $items->push([
                                                   'id' => "package-{$package->id}",
                                                   'name' => $package->package_name,
                                                   'price' => $package->offer_price,
                                                   'mrp' => $package->mrp_price,
                                                   'type' => 'package',
                                                   'options' => $options,
                                               ]);
                                           }
                                       }

                                       if ($items->isEmpty()) {
                                           return [
                                               Placeholder::make('noItems')
                                                   ->content('No tests or packages available for this lab.')
                                                   ->columnSpanFull(),
                                           ];
                                       }

                                       // 🔹 Build a card per test OR package
                                       return $items->map(function ($item) {
                                           // Build title with flex so price can sit on right
                                           $title = "
							        <div class='flex justify-between items-center w-full'>
							            <span class='font-medium text-gray-900'>{$item['name']}</span>
							            ".(! empty($item['price'])
                                                       ? "<span class='text-green-600 font-semibold'>Offer Price - ₹{$item['price']}</span>"
                                                       : ''
                                           ).'
							        </div>
							    ';

                                           return Section::make(new HtmlString($title))
                                               ->schema([
                                                   Grid::make(12) // 🔹 make 12-column grid
                                                       ->schema([
                                                           DatePicker::make("appointment.items.{$item['id']}.preferred_date")
                                                               ->label('Preferred Date')
                                                               ->required()
                                                               ->minDate(now())
                                                               ->columnSpan(4), // 4/12

                                                           TimePicker::make("appointment.items.{$item['id']}.preferred_time")
                                                               ->label('Preferred Time')
                                                               ->withoutSeconds()
                                                               ->required()
                                                               ->columnSpan(4), // 4/12

                                                           Select::make("appointment.items.{$item['id']}.visit_type")
                                                               ->label('Visit Type')
                                                               ->options($item['options'])
                                                               ->required()
                                                               ->default(array_key_first($item['options']))
                                                               ->columnSpan(4), // 4/12
                                                       ]),
                                               ])
                                               ->collapsible()
                                               ->compact()
                                               ->columnSpanFull();
                                       })->toArray();
                                   }),
                        ]),

                    // STEP 5: Payment

                    Step::make('Payment')
                        ->schema([
                            // 🔹 Payment Summary first
                            Section::make('Payment Summary')
                                   ->schema([
                                       Placeholder::make('summary')
                                           ->label('Price Summary')
                                           ->content(function ($get) {
                                               $testIds = $get('appointment.items_test_ids') ?? [];
                                               $packageIds = $get('appointment.items_package_ids') ?? [];
                                               $labId = $get('appointment.lab_id'); // Lab context

                                               $totalMrp = 0;
                                               $totalPrice = 0;

                                               $rows = [];

                                               // 🔹 Tests (join with lab_test_mappings)
                                               if (! empty($testIds)) {
                                                   $tests = \DB::table('lab_test_mappings as ltm')
                                                       ->join('tests as t', 't.id', '=', 'ltm.test_id')
                                                       ->where('ltm.lab_id', $labId)
                                                       ->whereIn('ltm.test_id', $testIds)
                                                       ->select([
                                                           't.test_name as name',
                                                           'ltm.mrp_price as mrp',
                                                           'ltm.offer_price as final',
                                                       ])
                                                       ->get()
                                                       ->map(function ($row) {
                                                           return [
                                                               'name' => $row->name,
                                                               'mrp' => $row->mrp,
                                                               'discount' => $row->mrp - $row->final,
                                                               'final' => $row->final,
                                                           ];
                                                       });

                                                   foreach ($tests as $test) {
                                                       $rows[] = $test;
                                                       $totalMrp += $test['mrp'];
                                                       $totalPrice += $test['final'];
                                                   }
                                               }

                                               // 🔹 Packages (direct from packages table)
                                               if (! empty($packageIds)) {
                                                   $packages = Package::whereIn('id', $packageIds)
                                                       ->get(['package_name as name', 'mrp_price as mrp', 'offer_price as final'])
                                                       ->map(function ($row) {
                                                           return [
                                                               'name' => $row->name,
                                                               'mrp' => $row->mrp,
                                                               'discount' => $row->mrp - $row->final,
                                                               'final' => $row->final,
                                                           ];
                                                       });

                                                   foreach ($packages as $package) {
                                                       $rows[] = $package;
                                                       $totalMrp += $package['mrp'];
                                                       $totalPrice += $package['final'];
                                                   }
                                               }

                                               // 🔹 Totals
                                               $discountTotal = $totalMrp - $totalPrice;

                                               // 🔹 Build Table HTML
                                               $html = '<div class="overflow-x-auto">
                            <table class="w-full border border-gray-300 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border px-2 py-1 text-left">Name</th>
                                        <th class="border px-2 py-1 text-right">MRP</th>
                                        <th class="border px-2 py-1 text-right">Discount</th>
                                        <th class="border px-2 py-1 text-right">Offer</th>
                                    </tr>
                                </thead>
                                <tbody>';

                                               foreach ($rows as $row) {
                                                   $html .= "<tr>
                                <td class='border px-2 py-1'>{$row['name']}</td>
                                <td class='border px-2 py-1 text-right'>₹{$row['mrp']}</td>
                                <td class='border px-2 py-1 text-right'>₹{$row['discount']}</td>
                                <td class='border px-2 py-1 text-right'>₹{$row['final']}</td>
                              </tr>";
                                               }

                                               $html .= "   </tbody>
                                <tfoot class='bg-gray-50 font-semibold'>
                                    <tr>
                                        <td class='border px-2 py-1 text-right'>Total</td>
                                        <td class='border px-2 py-1 text-right'>₹{$totalMrp}</td>
                                        <td class='border px-2 py-1 text-right'>₹{$discountTotal}</td>
                                        <td class='border px-2 py-1 text-right'>₹{$totalPrice}</td>
                                    </tr>
                                </tfoot>
                            </table>
                          </div>";

                                               return new HtmlString($html);
                                           })
                                           ->columnSpanFull(),

                                   ]),

                            Radio::make('appointment.payment_method')
                                   ->label('Payment Method')
                                   ->options([
                                    'pay_now' => 'Pay Now',
                                    'pay_later' => 'Pay Later',
                                    'both' => 'Both',
                                ])
                                   ->inline()
                                   ->required()
                                   ->reactive(),
                            // 🔹 Confirmation Flow
                            Section::make('Confirmation')
                                   ->visible(fn (Get $get) => filled($get('appointment.payment_method')))
                                   ->schema([
                                    Actions::make([
                                           Action::make('confirmAppointment')
                                               ->label('Confirm Appointment')
                                               ->color('success')
                                               ->action(function () {
                                                   $this->form->validate();
                                                   $appointment = $this->previewAndPersist(dryRun: false);

                                                   $method = $appointment->payment_method;
                                                   if ($method === 'pay_now') {
                                                       Notification::make()
                                                           ->title('Appointment saved')
                                                           ->body('Appointment #'.$appointment->id.' saved. Payment link has been sent to the patient.')
                                                           ->success()
                                                           ->send();
                                                   } else {
                                                       AppointmentEmailService::sendConfirmationInvoice($appointment);
                                                       $bodyText = $method === 'both'
                                                            ? 'Appointment #'.$appointment->id.' saved. Confirmation email with payment options has been sent to the patient.'
                                                            : 'Appointment #'.$appointment->id.' confirmed (Pay Later).';
                                                       Notification::make()
                                                           ->title('Appointment saved')
                                                           ->body($bodyText)
                                                           ->success()
                                                           ->send();
                                                   }

                                                   return redirect()->to('/admin/book-appointment');
                                               }),
                                    ]),
                                 ]),
                        ]),

                ])->submitAction(false)
                    ->nextAction(fn (Action $action) => $action->label('Next')->icon('heroicon-m-arrow-right'))
                    ->previousAction(fn (Action $action) => $action->label('Back')->icon('heroicon-m-arrow-left')),
            ])
            ->statePath('state');
    }

    // ---------- Helpers ----------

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
                $p->last_name,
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

    protected function recalculateTotal(): void
    {
        $type = data_get($this->state, 'appointment.appointment_type');
        $labId = data_get($this->state, 'appointment.lab_id');
        $testIds = collect(data_get($this->state, 'appointment.items_test_ids', []))->filter()->values();
        $packageIds = collect(data_get($this->state, 'appointment.items_package_ids', []))->filter()->values();
        $sum = 0;
        // Lab test total
        if ($type === 'lab_test' && $testIds->isNotEmpty() && $labId) {
            $tests = \DB::table('lab_test_mappings')
                ->where('lab_id', $labId)
                ->whereIn('test_id', $testIds)
                ->get(['offer_price', 'mrp_price']);

            foreach ($tests as $test) {
                $sum += (float) ($test->offer_price ?? $test->mrp_price ?? 0);
            }
        }
        // Package total
        if ($type === 'health_package' && $packageIds->isNotEmpty()) {
            $packages = \DB::table('packages')
                ->whereIn('id', $packageIds)
                ->get(['offer_price', 'mrp_price']);

            foreach ($packages as $pkg) {
                $sum += (float) ($pkg->offer_price ?? $pkg->mrp_price ?? 0);
            }
        }
        data_set($this->state, 'appointment.total_price', number_format($sum, 2, '.', ''));
    }

    /**
     * Create/Update Appointment based on current state.
     * - dryRun: if true, do not persist, just validate.
     * - createOnly: if true, create appointment shell (for payment link) but don't confirm.
     */
    protected function previewAndPersist(bool $dryRun = true, bool $createOnly = false): Appointment
    {
        $s = $this->state;

        // 1) Patient
        $patientId = data_get($s, 'patient_id');
        $patient = Patient::findOrFail($patientId);

        // 2) Top-level appointment fields
        $a = data_get($s, 'appointment');
        $type = $a['appointment_type'] ?? null;

        $appointmentData = [
            'patient_id' => $patientId,
            'appointment_type' => $type,
            'location' => $a['location'] ?? null,
            'lab_id' => $a['lab_id'] ?? null,
            'home_sample_collection' => (bool) ($a['home_sample_collection'] ?? false),
            'special_instructions' => $a['special_instructions'] ?? null,
            'total_price' => (float) ($a['total_price'] ?? 0),
            'payment_method' => $a['payment_method'] ?? null,
            'created_by' => auth()->id(),
        ];

        \DB::beginTransaction();
        try {
            // 3) Create the appointment shell
            $appointment = Appointment::create($appointmentData);

            // 4) Build items to persist (with per-item scheduling)
            $itemsState = collect($a['items'] ?? []); // keys like "test-12", "package-7"

            $itemsToInsert = collect();

            if ($type === 'lab_test') {
                $testIds = collect($a['items_test_ids'] ?? [])->filter()->values();
                if ($testIds->isNotEmpty() && $appointment->lab_id) {
                    $tests = \DB::table('lab_test_mappings')
                        ->where('lab_id', $appointment->lab_id)
                        ->whereIn('test_id', $testIds)
                        ->get(['id', 'test_id', 'offer_price']); // id = mapping id

                    foreach ($tests as $t) {
                        $key = "test-{$t->test_id}"; // matches the Step 4 component naming
                        $perItem = $itemsState->get($key, []);

                        $itemsToInsert->push([
                            'appointment_id' => $appointment->id,
                            'item_type' => 'test',
                            'item_id' => $t->id, // keep your existing "mapping id" storage
                            'price' => $t->offer_price,
                            'preferred_date' => data_get($perItem, 'preferred_date'),
                            'preferred_time' => data_get($perItem, 'preferred_time'),
                            'visit_type' => data_get($perItem, 'visit_type'), // 'lab' | 'home'
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } elseif ($type === 'health_package') {
                $packageIds = collect($a['items_package_ids'] ?? [])->filter()->values();

                // We can still price from packages table (as you do), but we also need the item’s per-item fields
                $packages = \DB::table('packages')
                    ->whereIn('id', $packageIds)
                    ->get(['id', 'offer_price']);

                foreach ($packages as $p) {
                    $key = "package-{$p->id}"; // matches the Step 4 component naming
                    $perItem = $itemsState->get($key, []);

                    $itemsToInsert->push([
                        'appointment_id' => $appointment->id,
                        'item_type' => 'package',
                        'item_id' => $p->id,
                        'price' => $p->offer_price,
                        'preferred_date' => data_get($perItem, 'preferred_date'),
                        'preferred_time' => data_get($perItem, 'preferred_time'),
                        'visit_type' => data_get($perItem, 'visit_type'), // 'lab' | 'home'
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // 5) Validate that every item has date & time (defensive)
            if ($itemsToInsert->isEmpty()) {
                throw new \RuntimeException('No items selected for this appointment.');
            }
            foreach ($itemsToInsert as $row) {
                if (blank($row['preferred_date']) || blank($row['preferred_time'])) {
                    throw new \RuntimeException('Each selected test/package must have a preferred date & time.');
                }
            }

            // 6) Insert items
            \DB::table('appointment_items')->insert($itemsToInsert->all());

            // 7) Payment link for Pay Now or Both
            if (in_array($appointment->payment_method ?? null, ['pay_now', 'both'], true)) {
                $validMinutes = ($appointment->payment_method === 'both') ? 1440 : 30;
                $meta = PaymentService::createPaymentLink($appointment, validMinutes: $validMinutes);
                $appointment->payment_link = $meta['link'];
                $appointment->payment_link_expires_at = $meta['expires_at'];
                $appointment->payment_status = 'pending';
                $appointment->save();

                if ($appointment->payment_method === 'pay_now') {
                    AppointmentEmailService::sendPaymentLinkEmail($appointment);
                    // Dispatch delayed job to check and cancel if unpaid after 30 minutes
                    \App\Jobs\CancelExpiredAppointmentJob::dispatch($appointment)->delay(now()->addMinutes(30));
                }
            }

            // 8) Confirm when appropriate
            if (! $createOnly) {
                if (in_array($appointment->payment_method, ['pay_later', 'pay_on_arrival', 'both'], true)) {
                    $appointment->appointment_status = 'confirmed';
                } elseif ($appointment->payment_method === 'pay_now' && $appointment->payment_status === 'paid') {
                    $appointment->appointment_status = 'confirmed';
                }
                $appointment->save();
            }

            \DB::commit();

            return $appointment;
        } catch (\Throwable $e) {
            \DB::rollBack();
            report($e);
            Notification::make()
                ->title('Failed to save appointment')
                ->body($e->getMessage())
                ->danger()
                ->send();
            $this->halt();
        }
    }
}
