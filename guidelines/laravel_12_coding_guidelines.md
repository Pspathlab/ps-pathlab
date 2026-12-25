# Laravel 12 Coding Guidelines & Best Practices
**Project:** PS PathLab (Clinical Diagnostics Platform)  
**Target:** Laravel 12.x | PHP 8.2+ | Filament v3 | Strict Typing  
**Goal:** Clean, Scalable, Secure, and Maintainable Architecture

---

## Table of Contents
1. [Core Architectural Philosophy](#1-core-architectural-philosophy)
2. [Project Layer Structure & Responsibilities](#2-project-layer-structure--responsibilities)
3. [PHP 8.2+ & Modern Laravel 12 Conventions](#3-php-82--modern-laravel-12-conventions)
4. [Controllers & Routing Best Practices](#4-controllers--routing-best-practices)
5. [Business Logic: Actions & Services](#5-business-logic-actions--services)
6. [Eloquent Models & Database Performance](#6-eloquent-models--database-performance)
7. [Filament v3 Admin Standards](#7-filament-v3-admin-standards)
8. [Security, Authorization & PHI Data Privacy](#8-security-authorization--phi-data-privacy)
9. [Error Handling, Exceptions & Logging](#9-error-handling-exceptions--logging)
10. [Queues, Jobs & Event-Driven Architecture](#10-queues-jobs--event-driven-architecture)
11. [API Design & JSON Response Standards](#11-api-design--json-response-standards)
12. [Code Style, Tooling & Testing (Pint & PHPUnit)](#12-code-style-tooling--testing)
13. [Naming Conventions Quick Reference](#13-naming-conventions-quick-reference)

---

## 1. Core Architectural Philosophy

To build a high-performance, robust diagnostic healthcare platform, code must follow these foundational software engineering principles:

*   **Single Responsibility Principle (SRP)**: Each class, controller, service, action, or model must have only one reason to change.
*   **Skinny Controllers, Rich Domain**: Controllers only orchestrate HTTP requests and responses. Business logic belongs in **Actions** or **Services**.
*   **Explicit over Implicit**: Use strict types, explicit method signatures, typed properties, and named arguments where readability is improved.
*   **Fail Fast & Handle Gracefully**: Validate inputs early via Form Requests, throw meaningful domain exceptions, and maintain idempotent state operations.
*   **Zero N+1 Queries**: Never lazy-load relationships inside loops or templates. Always use eager loading (`with`, `loadMissing`).

---

## 2. Project Layer Structure & Responsibilities

Organize the codebase into clear, decoupled layers:

```text
app/
├── Actions/              # Single-purpose domain tasks (e.g., CreateAppointmentAction, GenerateInvoiceAction)
├── Enums/                # PHP 8.2+ Backed Enums for statuses, types, and roles
├── Exports/              # Excel / PDF report export definitions (Maatwebsite / PDF)
├── Filament/             # Filament Admin Panels, Resources, Widgets, and Pages
├── Helpers/              # Pure utility functions (keep minimal; prefer dedicated services)
├── Http/
│   ├── Controllers/      # HTTP layer only (delegates to Actions/Services)
│   ├── Middleware/       # Request filtering (auth, role checks, session guards)
│   ├── Requests/         # Form validation & authorization classes
│   └── Resources/        # API Transformation / JsonResource serializers
├── Jobs/                 # Asynchronous background jobs (emails, SMS, PDF processing)
├── Mail/                 # Mailable notification classes
├── Models/               # Eloquent models, casts, scopes, and relationship definitions
├── Observers/            # Model lifecycle hooks (audit logging, cache clearing)
├── Policies/             # Model-level authorization gates
└── Services/             # Multi-step business workflows & 3rd party SDKs (Razorpay, Msg91, FPDI)
```

---

## 3. PHP 8.2+ & Modern Laravel 12 Conventions

### 3.1 Strict Typing
Every PHP file in `app/`, `config/`, `database/`, and `tests/` **MUST** declare strict types at the very top:

```php
<?php

declare(strict_types=1);

namespace App\Services;

class PaymentService
{
    // ...
}
```

### 3.2 Constructor Property Promotion & Readonly Properties
Use constructor property promotion and `readonly` properties or classes for immutable services and DTOs:

```php
// ✅ Good: Clean, readable, type-safe
namespace App\Services;

use Razorpay\Api\Api;

final class PaymentService
{
    public function __construct(
        private readonly Api $razorpay,
        private readonly string $keyId,
    ) {}
}
```

### 3.3 PHP 8.2+ Backed Enums
Avoid magic strings (`'pending'`, `'paid'`, `'completed'`) or integer flags. Always define and use typed Backed Enums:

```php
// app/Enums/AppointmentStatus.php
namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case SampleCollected = 'sample_collected';
    case InLab = 'in_lab';
    case ReportReady = 'report_ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending Confirmation',
            self::Confirmed => 'Confirmed',
            self::SampleCollected => 'Sample Collected',
            self::InLab => 'Processing in Lab',
            self::ReportReady => 'Report Ready',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed, self::ReportReady, self::Completed => 'success',
            self::SampleCollected, self::InLab => 'info',
            self::Cancelled => 'danger',
        };
    }
}
```

### 3.4 Modern Laravel 12 Model Casting Method
Laravel 11/12 replaces the `$casts` property with the `casts()` method, enabling method calls, enums, and native type-casting:

```php
// app/Models/Appointment.php
namespace App\Models;

use App\Enums\AppointmentStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'appointment_status' => AppointmentStatus::class,
            'payment_status' => PaymentStatus::class,
            'amount' => 'decimal:2',
            'meta' => 'array',
            'is_home_collection' => 'boolean',
        ];
    }
}
```

### 3.5 Modern Attribute Accessors & Mutators
Use `Illuminate\Database\Eloquent\Casts\Attribute` instead of legacy `getFooAttribute` / `setFooAttribute`:

```php
use Illuminate\Database\Eloquent\Casts\Attribute;

protected function patientFullName(): Attribute
{
    return Attribute::make(
        get: fn () => trim("{$this->first_name} {$this->last_name}"),
        set: fn (string $value) => ['first_name' => explode(' ', $value)[0] ?? ''],
    );
}
```

### 3.6 NEVER Use `env()` Outside of `config/`
When configuration is cached via `php artisan config:cache` in production, `env()` returns `null`.
*   ❌ **Forbidden:** `$key = env('RAZORPAY_KEY');`
*   ✅ **Required:** `$key = config('services.razorpay.key');`

---

## 4. Controllers & Routing Best Practices

### 4.1 Skinny Controllers
Controllers must do only 3 things:
1. Validate & Authorize the request (via Form Request).
2. Call an Action or Service.
3. Return a Response (View, Redirect, JSON, or Binary Download).

```php
// ✅ Good Controller Example
namespace App\Http\Controllers\Patient;

use App\Actions\Booking\CreateAppointmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\StoreBookingRequest;
use Illuminate\Http\RedirectResponse;

class BookingController extends Controller
{
    public function store(
        StoreBookingRequest $request,
        CreateAppointmentAction $action
    ): RedirectResponse {
        $appointment = $action->execute($request->validatedDTO());

        return redirect()
            ->route('patient.bookings.show', $appointment)
            ->with('success', 'Your appointment has been booked successfully.');
    }
}
```

### 4.2 Dedicated Form Requests
Never write `$request->validate([...])` inside controller methods for complex endpoints. Generate dedicated Form Requests:

```bash
php artisan make:request Patient/StoreBookingRequest
```

```php
namespace App\Http\Requests\Patient;

use App\DTOs\BookingData;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'test_ids' => ['required_without:package_ids', 'array'],
            'test_ids.*' => ['integer', 'exists:tests,id'],
            'package_ids' => ['required_without:test_ids', 'array'],
            'package_ids.*' => ['integer', 'exists:packages,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string'],
            'collection_type' => ['required', 'in:lab,home'],
            'address_id' => ['required_if:collection_type,home', 'nullable', 'exists:addresses,id'],
        ];
    }

    public function validatedDTO(): BookingData
    {
        return BookingData::fromRequest($this);
    }
}
```

### 4.3 Routing Conventions
*   Group related routes with prefixes and names.
*   Avoid business logic closures directly in `routes/web.php`. Move logic to invokable or resource controllers.
*   Always name routes using snake_case or kebab-case dot notation (e.g. `patient.bookings.download-pdf`).

---

## 5. Business Logic: Actions & Services

### 5.1 When to use Actions vs Services
*   **Action (`app/Actions/`)**: Single-purpose, atomic domain operation. Follows the Command pattern with an `execute()` or `handle()` method.
    *   *Examples:* `CreateAppointmentAction`, `CancelAppointmentAction`, `ApplyCouponAction`.
*   **Service (`app/Services/`)**: Stateful manager, multi-step coordinator, or external client wrapper.
    *   *Examples:* `RazorpayPaymentService`, `WhatsAppMessageService`, `PdfHandlerService`.

### 5.2 Action Pattern Example
```php
namespace App\Actions\Booking;

use App\DTOs\BookingData;
use App\Enums\AppointmentStatus;
use App\Enums\PaymentStatus;
use App\Events\AppointmentCreatedEvent;
use App\Models\Appointment;
use App\Services\BookingCodeService;
use Illuminate\Support\Facades\DB;

final class CreateAppointmentAction
{
    public function __construct(
        private readonly BookingCodeService $codeService,
    ) {}

    public function execute(BookingData $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            $appointment = Appointment::create([
                'booking_code' => $this->codeService->generate(),
                'patient_id' => $data->patientId,
                'user_id' => $data->userId,
                'appointment_date' => $data->appointmentDate,
                'time_slot' => $data->timeSlot,
                'collection_type' => $data->collectionType,
                'address_id' => $data->addressId,
                'total_amount' => $data->calculateTotal(),
                'appointment_status' => AppointmentStatus::Pending,
                'payment_status' => PaymentStatus::Pending,
            ]);

            if (!empty($data->testIds)) {
                $appointment->tests()->attach($data->testIds);
            }

            if (!empty($data->packageIds)) {
                $appointment->packages()->attach($data->packageIds);
            }

            AppointmentCreatedEvent::dispatch($appointment);

            return $appointment;
        });
    }
}
```

---

## 6. Eloquent Models & Database Performance

### 6.1 Strict Model Definitions
*   Always specify `$fillable` (never leave unguarded models in web routes).
*   Add return types to all Eloquent relationships (`BelongsTo`, `HasMany`, `BelongsToMany`, `MorphTo`).

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Appointment extends Model
{
    protected $fillable = [
        'booking_code',
        'patient_id',
        'user_id',
        'address_id',
        'appointment_date',
        'time_slot',
        'collection_type',
        'total_amount',
        'appointment_status',
        'payment_status',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'appointment_test')
            ->withTimestamps();
    }
}
```

### 6.2 Preventing N+1 Queries
In `app/Providers/AppServiceProvider.php`, prevent lazy loading in non-production environments to catch N+1 bugs during development:

```php
namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());
    }
}
```

### 6.3 Database Transactions & Safety
Wrap all multi-table or multi-step mutations in `DB::transaction()`:

```php
use Illuminate\Support\Facades\DB;

DB::transaction(function () use ($booking, $payment) {
    $booking->update(['payment_status' => PaymentStatus::Paid]);
    $payment->update(['status' => 'captured']);
    // Automatic rollback if any exception is thrown
});
```

### 6.4 Handling Large Datasets
Never use `Model::all()` or `->get()` on large tables. Use `chunkById()` or `lazy()`:

```php
// ✅ Good for batch jobs or exports
Appointment::where('created_at', '<=', now()->subMonths(6))
    ->chunkById(100, function ($appointments) {
        foreach ($appointments as $appointment) {
            // Process record
        }
    });
```

---

## 7. Filament v3 Admin Standards

### 7.1 Resource Architecture
*   Keep `Resource` files clean by modularizing form and table definitions when they grow large.
*   Always define explicit `$recordTitleAttribute` and configure eager loading for table relationships.

```php
// app/Filament/Resources/AppointmentResource.php
namespace App\Filament\Resources;

use App\Models\Appointment;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;
    protected static ?string $recordTitleAttribute = 'booking_code';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['patient', 'tests', 'packages', 'user']);
    }
}
```

### 7.2 Filament Table & Form Optimization
*   Use `->searchable()` and `->sortable()` only on indexed database columns.
*   For reactive form fields, use `->live(onBlur: true)` or `->debounce('500ms')` instead of unconditional `->live()` to avoid excessive network roundtrips.
*   Integrate authorization with Filament Shield / Spatie Policies on all Filament resources.

---

## 8. Security, Authorization & PHI Data Privacy

### 8.1 Protected Health Information (PHI) Storage
*   **Mandatory Disk**: Patient diagnostic reports, medical IDs, and lab test results **MUST** be stored on the `private` disk (`storage/app/private/`).
*   ❌ **Never** store patient reports in `public` or `storage/app/public/`.
*   ❌ **Never** create public symlinks directly to folders containing patient test results.

### 8.2 Authorized Document Streaming
Streaming or downloading private documents must always verify authentication and model ownership:

```php
// app/Http/Controllers/PatientDocumentController.php
namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientDocumentController extends Controller
{
    public function download(Request $request, Appointment $appointment, string $filename): StreamedResponse
    {
        // 1. Authorize: Ensure authenticated user owns the appointment or has staff permission
        $this->authorize('view', $appointment);

        $filePath = "reports/{$appointment->id}/{$filename}";

        if (!Storage::disk('private')->exists($filePath)) {
            abort(404, 'Diagnostic report not found.');
        }

        return Storage::disk('private')->download($filePath);
    }
}
```

### 8.3 Payment Webhook Security (Razorpay)
*   Always verify cryptographic signatures before mutating booking state.
*   Process webhooks idempotently (ensure repeated delivery of the same webhook does not create duplicate transactions).

```php
// Verify Razorpay Webhook Signature
$api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
$api->utility->verifyWebhookSignature($payload, $signature, config('services.razorpay.webhook_secret'));
```

---

## 9. Error Handling, Exceptions & Logging

### 9.1 Custom Domain Exceptions
Throw specific domain exceptions instead of generic `\Exception`:

```php
// app/Exceptions/BookingSlotUnavailableException.php
namespace App\Exceptions;

use Exception;

class BookingSlotUnavailableException extends Exception
{
    public function __construct(string $date, string $slot)
    {
        parent::__construct("The selected time slot [{$slot}] on [{$date}] is no longer available.");
    }
}
```

### 9.2 Centralized Exception Handling in Laravel 12
Configure exception reporting and custom renderers in `bootstrap/app.php`:

```php
// bootstrap/app.php
->withExceptions(function (Exceptions $exceptions) {
    $exceptions->render(function (BookingSlotUnavailableException $e, Request $request) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return back()->with('error', $e->getMessage());
    });
})
```

### 9.3 Structured & Safe Contextual Logging
*   Always pass structured context arrays to `Log::info()`, `Log::warning()`, `Log::error()`.
*   ❌ **Never** log plain passwords, OTPs, CVVs, or full credit card details.

```php
use Illuminate\Support\Facades\Log;

Log::info('Appointment status updated', [
    'appointment_id' => $appointment->id,
    'old_status' => $oldStatus->value,
    'new_status' => $newStatus->value,
    'updated_by_user_id' => auth()->id(),
]);
```

---

## 10. Queues, Jobs & Event-Driven Architecture

### 10.1 Background Job Delegation
Move time-intensive tasks to background queues (`ShouldQueue`):
*   PDF report generation & merging (FPDI / TCPDF / DomPDF).
*   SMS dispatching via Msg91.
*   WhatsApp notifications.
*   Transactional emails.

```php
// app/Jobs/SendAppointmentConfirmationJob.php
namespace App\Jobs;

use App\Models\Appointment;
use App\Services\WhatsAppMessageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendAppointmentConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60; // Wait 60s before retry

    public function __construct(
        public readonly Appointment $appointment
    ) {}

    public function handle(WhatsAppMessageService $whatsAppService): void
    {
        $whatsAppService->sendBookingConfirmation($this->appointment);
    }

    public function failed(?Throwable $exception): void
    {
        \Log::error('Failed to dispatch WhatsApp confirmation', [
            'appointment_id' => $this->appointment->id,
            'error' => $exception?->getMessage(),
        ]);
    }
}
```

---

## 11. API Design & JSON Response Standards

### 11.1 Uniform JSON Response Format
All AJAX and REST endpoints must return a predictable payload:

```json
{
  "success": true,
  "message": "Operation completed successfully.",
  "data": { ... },
  "errors": null
}
```

### 11.2 Dedicated JsonResource Serializers
Transform Eloquent models using API resources rather than exposing raw database structures:

```php
// app/Http/Resources/TestResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->test_name,
            'code' => $this->test_code,
            'price' => (float) $this->price,
            'sample_type' => $this->sample_type,
            'fasting_required' => (bool) $this->is_fasting_required,
        ];
    }
}
```

---

## 12. Code Style, Tooling & Testing

### 12.1 Laravel Pint (Code Style Enforcement)
Run Laravel Pint before every git commit to adhere to PSR-12 and Laravel styling:

```bash
# Fix styling across all files
vendor/bin/pint

# Test styling without modifying
vendor/bin/pint --test
```

### 12.2 Automated Testing
Write automated tests (Unit & Feature) for critical domain flows:
*   Booking calculation & cart discount logic.
*   Payment gateway signature validation.
*   Private file authorization checks.

```bash
php artisan test
```

```php
// tests/Feature/PatientBookingTest.php
test('patient cannot download another patient report', function () {
    $patientA = Patient::factory()->create();
    $patientB = Patient::factory()->create();
    $appointmentB = Appointment::factory()->create(['patient_id' => $patientB->id]);

    $this->actingAs($patientA->user)
        ->get(route('patient.documents.download', [$appointmentB, 'report.pdf']))
        ->assertForbidden();
});
```

---

## 13. Naming Conventions Quick Reference

| Component | Standard | Example |
| :--- | :--- | :--- |
| **Model** | Singular PascalCase | `Appointment`, `LabTest`, `Package` |
| **Database Table** | Plural snake_case | `appointments`, `lab_tests`, `packages` |
| **Pivot Table** | Singular alphabetical snake_case | `appointment_test`, `package_test` |
| **Foreign Key** | Singular model + `_id` | `patient_id`, `appointment_id` |
| **Enum** | Singular PascalCase | `AppointmentStatus`, `PaymentMethod` |
| **Controller** | Singular PascalCase + `Controller` | `AppointmentController`, `CartController` |
| **Action** | Verb + Subject + `Action` | `CreateAppointmentAction`, `ApplyCouponAction` |
| **Service** | Subject + `Service` | `PaymentService`, `WhatsAppMessageService` |
| **Form Request** | Verb/Context + Subject + `Request` | `StoreBookingRequest`, `UpdateProfileRequest` |
| **Job** | Verb + Subject + `Job` | `ProcessReportPdfJob`, `SendOtpSmsJob` |
| **Event** | Subject + PastVerb + `Event` | `AppointmentBookedEvent`, `PaymentReceivedEvent` |
| **Listener** | Verb + Action/Subject + `Listener` | `NotifyPatientOnBookingListener` |
| **Policy** | Model + `Policy` | `AppointmentPolicy`, `PatientDocumentPolicy` |
| **Resource** | Model + `Resource` | `TestResource`, `AppointmentResource` |
| **Route Name** | lowercase dot notation (kebab/snake) | `patient.bookings.store`, `admin.reports.download` |
| **Database Migration**| `create_<table>_table` | `create_appointments_table.php` |

---
*PS PathLab Engineering Standards & Architecture Documentation*
