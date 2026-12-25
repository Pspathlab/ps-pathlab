<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Doctor;
use App\Models\Appointment;
use Razorpay\Api\Api;
use App\Http\Controllers\Webhook\RazorpayWebhookController;
use App\Http\Controllers\PatientDocumentController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\BookingPrintController;
use App\Http\Controllers\ReportToggleController;
use App\Http\Controllers\Patient\OtpLoginController;
use App\Http\Controllers\Patient\PatientAuthController;
use App\Http\Controllers\Patient\PageController;
use App\Http\Controllers\Patient\FaqController;
use App\Http\Controllers\Patient\SubscribeController;
use App\Http\Controllers\Patient\HomeController;
use App\Http\Controllers\Patient\PackageController;
use App\Http\Controllers\Patient\CartController;
use App\Http\Controllers\Patient\CheckoutController;
use App\Http\Controllers\Patient\PaymentController;
use App\Http\Controllers\Patient\TestController;
use App\Http\Controllers\Patient\CityController;
use App\Http\Controllers\Patient\LabTestController;
use App\Http\Controllers\Patient\BookingController;
use App\Http\Controllers\Patient\AddressController;
use App\Http\Controllers\Patient\EnquiryController;
use App\Http\Controllers\Patient\AccountController;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\AppointmentInvoiceController;


Route::get('storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->where('filename', '.*');


Route::post('/filament/reports/toggle-header-footer', [ReportToggleController::class, 'toggle'])
    ->middleware(['auth'])
    ->name('filament.reports.toggle-header-footer');


Route::get('/bookings/{id}/print-pdf', [BookingPrintController::class, 'printPdf'])->name('bookings.printPdf');

// added 6/29/2026

Route::get('/invoice/{token}', [AppointmentInvoiceController::class, 'showInvoice'])
    ->name('appointments.invoice');

Route::get('/bookings/{booking}/print', [BookingPrintController::class, 'print'])->name('bookings.print');

Route::get('/bookings/{booking}/print', [BookingPrintController::class, 'print'])->name('bookings.print');

Route::get('/patient-documents/{document}', [PatientDocumentController::class, 'view'])
    ->name('patient.documents.view');

Route::get('/booking-documents/{file}', function ($file) {
    $file = str_replace('|', '/', $file);

    if (!Storage::disk('private')->exists($file)) {
        abort(404);
    }

    return Storage::disk('private')->download($file);
})->name('booking-documents.download');



Route::redirect('/admin', '/admin/dashboard');

Route::get('/print-doctors', function () {
    $doctors = Doctor::all()->map(function ($doctor) {
        foreach ($doctor->getAttributes() as $key => $value) {
            if (is_string($value)) {
                $doctor->$key = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $value);
                $doctor->$key = mb_convert_encoding($doctor->$key, 'UTF-8', 'UTF-8');
            }
        }
        return $doctor;
    });

    return view('filament.exports.print-doctors', compact('doctors'));
})->name('doctors.print');

Route::get('/subscriptions/print', function () {
    $subscriptions = \App\Models\Subscription::all();
    return view('filament.exports.subscriptions-pdf', compact('subscriptions'));
})->name('subscriptions.print');


Route::get('/razorpay/callback/{appointment}', function (Appointment $appointment) {
    $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

    try {
        // Fetch payment details
        $payments = $api->payment->all(['receipt' => (string) $appointment->id]);

        if (!empty($payments['items'])) {
            $payment = $payments['items'][0];

            if ($payment['status'] === 'captured') {
                $wasPaid = $appointment->payment_status === 'paid';
                $appointment->payment_status = 'paid';
                $appointment->appointment_status = 'confirmed';
                $appointment->transaction_id = $payment['id'];
                $appointment->save();

                if (!$wasPaid) {
                    \App\Services\AppointmentEmailService::sendPaymentSuccessEmail($appointment);
                }
                return redirect()->route('booking.success', $appointment->id)->with('message', 'Payment successful!');
            }
        }
        // If we reach here, payment was not successful/captured
        if ($appointment->payment_status !== 'paid' && $appointment->appointment_status !== 'cancelled') {
            $appointment->payment_status = 'failed';
            $appointment->appointment_status = 'cancelled';
            $appointment->save();
            \App\Services\AppointmentEmailService::sendPaymentFailedEmail($appointment);
        }

        return redirect()->route('booking.failed', $appointment->id)->with('message', 'Payment failed!');
    } catch (\Throwable $e) {
        report($e);
        return redirect()->route('booking.failed', $appointment->id)->with('message', 'Error: ' . $e->getMessage());
    }
});

Route::post('/webhook/razorpay', [RazorpayWebhookController::class, 'handleWebhook']);

/////////////////////////////
/*****Frontend Routes****/
////////////////////////////


Route::get('/login', [OtpLoginController::class, 'showLoginForm'])->name('patient.login');
Route::post('/send-otp', [OtpLoginController::class, 'sendOtp'])->name('patient.sendOtp');

Route::get('/verify-otp', [OtpLoginController::class, 'showOtpForm'])->name('patient.verifyOtpForm');
Route::post('/verify-otp', [OtpLoginController::class, 'verifyOtp'])->name('patient.verifyOtp');
Route::post('/resend-otp', [OtpLoginController::class, 'resendOtp'])->name('patient.resendOtp');
    // Registration
Route::get('/register', [PatientAuthController::class, 'registerPage'])->name('patient.register');
Route::post('/register/store', [PatientAuthController::class, 'registerStore'])->name('patient.register.store');
Route::post('/patients/ajax-store', [PatientAuthController::class, 'storeAjax'])
    ->name('patients.store.ajax');
Route::get('/patient/auth/login-success', function () {
    return view('patient.auth.login-success');
})->name('patient.login.success');


Route::get('/', [HomeController::class, 'index'])->name('patient.dashboard');

Route::post('/logout', [OtpLoginController::class, 'logout'])->name('patient.logout');

Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe.store');
Route::post('/patient-documents/store', [PatientDocumentController::class, 'store'])
    ->name('patient-documents.store');

    Route::get('/about-us',[HomeController::class,'aboutUs'])->name('about-us');
    Route::get('/blog',[HomeController::class,'blogs'])->name('blog-index');      

Route::middleware(['auth:patient'])->group(function () {
    Route::get('/account', [\App\Http\Controllers\Patient\AccountController::class, 'index'])
        ->name('patient.account');
    Route::get('/document/view/{id}', [PatientDocumentController::class, 'view'])
    ->name('patient-documents.view');
    Route::put('/patient/family/{id}', [\App\Http\Controllers\Patient\AccountController::class, 'updateMember'])
        ->name('patient.family.update');
    Route::post('/patient/family/ajax', [\App\Http\Controllers\Patient\AccountController::class, 'storeAjax'])->name('patient.family.ajax');
    Route::get('/my-reports', [\App\Http\Controllers\Patient\AccountController::class, 'myReports'])->name('patient.myReports');
    Route::post('/my-reports/check', [\App\Http\Controllers\Patient\AccountController::class, 'checkReports'])->name('patient.account.check');
    Route::get('/patient/booking/print-report/{order_id}', [\App\Http\Controllers\Patient\AccountController::class, 'printMergedReport'])->name('patient.booking.printReport');
    Route::post('/patient/booking/status',[\App\Http\Controllers\Patient\AccountController::class, 'checkBookingStatus'])->name('patient.booking.status');
});

// Show Contact Page
Route::get('/contact-us', [\App\Http\Controllers\Patient\ContactController::class, 'index'])->name('contact');
Route::get('/book-appointment', function () {
    return redirect()->route('contact');
})->name('appointment.book');

// Submit Contact Form
Route::post('/contact-us', [\App\Http\Controllers\Patient\ContactController::class, 'submit'])->name('contact.submit');
Route::get('/blogs', [\App\Http\Controllers\Patient\BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [\App\Http\Controllers\Patient\BlogController::class, 'show'])->name('blogs.show');
Route::get('/packages/{id}', [PackageController::class, 'packageDetails'])->name('package.details');
Route::post('/packages/submit', [PackageController::class, 'submit'])->name('packages.submit');
Route::get('/test/{id}', [TestController::class, 'show'])->name('test.show');
Route::post('/test/submit', [TestController::class, 'submit'])->name('test.submit');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/available-labs', [CartController::class, 'getAvailableLabs'])->name('cart.availableLabs');
Route::post('/cart/apply-lab', [CartController::class, 'applyLab'])->name('cart.applyLab');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Lab-wise packages listing page
Route::get('/packages', [\App\Http\Controllers\Patient\HealthPackageController::class, 'index'])->name('packages.index');

// Show all packages for a specific lab
Route::get('/lab/{lab}/packages', [\App\Http\Controllers\Patient\HealthPackageController::class, 'labPackages'])->name('packages.lab');
// Lab-wise tests listing page
Route::get('/tests', [LabTestController::class, 'index'])->name('tests.legacy');
Route::get('/lab-tests', [LabTestController::class, 'index'])->name('tests.index');
// Show all tests for a specific lab
Route::get('/lab/{lab}/tests', [\App\Http\Controllers\Patient\LabTestController::class, 'labTests'])->name('tests.lab');
Route::get('/lab/{url}', [\App\Http\Controllers\Patient\LabController::class, 'show'])->name('lab.show');
Route::post('/callcenter-enquiry', [\App\Http\Controllers\Patient\CallCenterEnquiryController::class, 'store'])->name('callcenter.enquiry.store');
Route::post('/slider-enquiry', [HomeController::class, 'sliderEnquiry'])->name('slider.enquiry');
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/all-labs', [HomeController::class, 'allLabs'])->name('labs.all');

Route::get('/search', function (Illuminate\Http\Request $request) {
    $query = $request->query('query');

    $tests = \App\Models\Test::where('test_name', 'LIKE', "%$query%")
            ->where('show_to_public', 1)
            ->get(['id','test_name']);

    $packages = \App\Models\Package::where('package_name', 'LIKE', "%$query%")
            ->where('is_public', 1)
            ->get(['id','package_name']);

    return response()->json([
        'tests' => $tests,
        'packages' => $packages
    ]);
});

Route::get('/search-tests', [LabTestController::class, 'searchTests']);
Route::get('/tests/results', [LabTestController::class, 'showResults'])->name('tests.results');
Route::get('/search-labs', [LabTestController::class, 'searchLabs']);
//Route::get('/lab/{lab}', [LabTestController::class, 'labTests'])->name('tests.lab');
// Home page search (NO city filter)
Route::get('/home-search', [LabTestController::class, 'homeSearch'])->name('home.search');
//Route::get('/packages/{id}', [TestController::class, 'show'])->name('packages.show');
Route::post('/cart/clear', function () {
    session()->forget('cart');
    return response()->json(['success' => true]);
})->name('cart.clear');
Route::post('/cart/select-patient', [CartController::class, 'selectPatient'])->name('cart.select.patient');
Route::post('/cart/select-address', [CartController::class, 'selectAddress'])->name('cart.select.address');
Route::post('/addresses/store-ajax', [AddressController::class, 'storeAjax'])
    ->name('addresses.store.ajax');

Route::get('/patient/{id}/addresses', [AddressController::class, 'byPatient']);
Route::post('/cart/update-slot', [CartController::class, 'updateSlot'])
    ->name('cart.update.slot');
Route::post('/cart/update-batch-slots', [CartController::class, 'updateBatchSlots'])
    ->name('cart.update.batch-slots');


Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout');
Route::post('/payment/initiate', [PaymentController::class, 'initiate'])->name('payment.initiate');
Route::post('/payment/success', [PaymentController::class, 'success'])
    ->name('payment.success');

Route::get('/booking-success/{appointment}', [BookingController::class, 'success'])
    ->name('booking.success');
Route::get('/booking-failed/{appointment}', [BookingController::class, 'failed'])
    ->name('booking.failed');
Route::post('/payment/cash', [PaymentController::class, 'payOnArrival'])
    ->name('payment.cash');

Route::prefix('patient/bookings')->middleware('auth:patient')->group(function () {
    Route::get('{booking}', [BookingController::class, 'show'])->name('patient.booking.show');
    Route::post('{booking}/cancel', [BookingController::class, 'cancel'])->name('patient.booking.cancel');
    Route::get('{booking}/reschedule', [BookingController::class, 'reschedule'])->name('patient.booking.reschedule');
    Route::get('{booking}/rebook-pay', [BookingController::class, 'rebookPay'])->name('patient.booking.rebook-pay');
});

Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');

Route::get('/package/{package}/labs', [PackageController::class, 'packageLabs'])->name('package.labs');
Route::get('/search/suggestions', [LabTestController::class, 'searchSuggestions'])
    ->name('search.suggestions');

