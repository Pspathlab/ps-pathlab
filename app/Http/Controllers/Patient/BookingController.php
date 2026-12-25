<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class BookingController extends Controller
{
    public function success(Appointment $appointment)
    {
    	$appointment->load(['items']);
        return view('patient.booking-success', compact('appointment'));
    }

    public function failed(Appointment $appointment)
    {
        $appointment->load(['items']);
        return view('patient.booking-failed', compact('appointment'));
    }

    public function rebookPay(Appointment $appointment)
    {
        $loggedPatient = auth('patient')->user();
        if (!$loggedPatient) {
            abort(403);
        }

        $familyPatientIds = \App\Models\Patient::where('mobile', $loggedPatient->mobile)->pluck('id');

        if (!$familyPatientIds->contains($appointment->patient_id)) {
            abort(403, 'Unauthorized access to this booking.');
        }

        // Regenerate payment link
        $meta = \App\Services\PaymentService::createPaymentLink($appointment, validMinutes: 30);

        $appointment->payment_link = $meta['link'];
        $appointment->payment_link_expires_at = $meta['expires_at'];
        $appointment->payment_status = 'pending';
        $appointment->appointment_status = 'pending'; // reset status to pending (rebook)
        $appointment->save();

        // Send payment link email
        \App\Services\AppointmentEmailService::sendPaymentLinkEmail($appointment);

        // Dispatch cancellation job
        \App\Jobs\CancelExpiredAppointmentJob::dispatch($appointment)->delay(now()->addMinutes(30));

        // Redirect directly to the Razorpay checkout link
        return redirect()->away($appointment->payment_link);
    }
}
