# Patient Security & Privacy Guidelines (HIPAA & Data Protection)

As a clinical laboratory platform (PS PathLab), security and privacy regarding patient medical data and Protected Health Information (PHI) are of paramount importance. This document establishes developer guidelines to ensure code remains compliant with privacy regulations and security best practices.

---

## 1. Protected Health Information (PHI) Definition

In this platform, PHI includes but is not limited to:
*   **Patient Profiles**: Names, ages, contact details, addresses, and UHIDs (Unique Health Identification).
*   **Diagnostic Orders**: Lab bookings, package transactions, and payment logs.
*   **Medical Documents**: Test reports, lab results, and diagnostic files.

---

## 2. Secure Document Storage & Retrieval

### 2.1 Use of Private Storage Disk
All uploaded patient reports and diagnostic documents **MUST** be stored on a secure, non-public disk (e.g., Laravel's `private` disk).
*   **Correct Placement**: Files must reside under `storage/app/private/` rather than `storage/app/public/`.
*   **Forbidden Practice**: Never expose direct symlinks from the public path to folders containing patient test results.

### 2.2 Authorized Access Verification
Retrieval of patient documents must enforce route-level authorization before downloading or viewing.

*Review Code Reference:* [web.php](file:///c:/xampp/htdocs/pspathlab/routes/web.php)
```php
Route::get('/booking-documents/{file}', function ($file) {
    $file = str_replace('|', '/', $file);

    // 1. Verify existence in private storage
    if (!Storage::disk('private')->exists($file)) {
        abort(404);
    }

    // ⚠️ TODO / Developer Instruction:
    // Insert authentication & ownership verification:
    // Ensure the authenticated patient owns the booking containing this file!
    
    return Storage::disk('private')->download($file);
})->name('booking-documents.download');
```

---

## 3. Patient Authentication & Session Control

### 3.1 OTP Authentication Flow
The system utilizes OTP-based logins to bypass static password vulnerabilities.
*   OTP codes should be cryptographically random and have a strict expiration duration (e.g., 5-10 minutes).
*   Once used, the OTP database record must be invalidated immediately to prevent replay attacks.
*   Log attempts to prevent brute-forcing OTP values by implementing a rate-limiter on `/verify-otp`.

### 3.2 Session Expirations
*   Patient web sessions should have shorter lifetimes compared to standard web portals.
*   Ensure that session tokens are automatically regenerated upon login and logout events using `session()->regenerate()`.

---

## 4. Payment Integrations & Webhook Audits (Razorpay)

### 4.1 Input Sanitization & Verification
When receiving payment callbacks or webhooks:
1.  **Do not rely on url queries alone** to determine booking completion.
2.  **Verify signature**: Always verify the cryptographic signature sent by the payment provider (Razorpay) against your local `RAZORPAY_SECRET` key.
3.  **Strict State Transition**: Booking status should only move to `confirmed` after verifying the payment status via the SDK:

*Review Code Reference:* [web.php](file:///c:/xampp/htdocs/pspathlab/routes/web.php)
```php
Route::get('/razorpay/callback/{appointment}', function (Appointment $appointment) {
    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    // Always wrap in try-catch and verify status directly with the Razorpay API before saving:
    ...
    if ($payment['status'] === 'captured') {
        $appointment->payment_status = 'paid';
        $appointment->appointment_status = 'confirmed';
        $appointment->save();
    }
});
```

---

## 5. Audit Logging & Diagnostic Security

*   **Database Logs**: All mutations of booking statuses or patient record modifications must be tracked.
*   **Report Printing Safety**: Ensure print routes (like PDF exporters [BookingPrintController.php](file:///c:/xampp/htdocs/pspathlab/app/Http/Controllers/BookingPrintController.php)) check user permissions before compiling. Never allow raw, unauthenticated URL tampering of report tokens to fetch other patients' data.
