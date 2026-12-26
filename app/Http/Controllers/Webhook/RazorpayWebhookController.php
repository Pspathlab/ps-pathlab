<?php

namespace App\Http\Controllers\Webhook;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Services\AppointmentEmailService;


class RazorpayWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Razorpay Webhook:', $payload);

        try {
            // Razorpay event type
            $event = $payload['event'] ?? null;

            if ($event === 'payment_link.paid') {
                $paymentEntity = $payload['payload']['payment_link']['entity'];

                $referenceId = $paymentEntity['reference_id'] ?? null; // we must pass appointment_id as reference_id when creating link
                if ($referenceId) {
                    $appointment = Appointment::find($referenceId);
                    if ($appointment) {
                        $wasPaid = $appointment->payment_status === 'paid';
                        $appointment->payment_status = 'paid';
                        $appointment->appointment_status = 'confirmed';
                        $appointment->save();
                        
                        
                          if (! $wasPaid) {
                            AppointmentEmailService::sendConfirmationInvoice($appointment);
                        }
                    }
                }
            }

            if ($event === 'payment_link.expired' || $event === 'payment.failed') {
                $paymentEntity = $payload['payload']['payment_link']['entity'];
                $referenceId = $paymentEntity['reference_id'] ?? null;

                if ($referenceId) {
                    $appointment = Appointment::find($referenceId);
                    if ($appointment) {
                        if ($appointment->payment_status !== 'paid' && $appointment->appointment_status !== 'cancelled') {
                            $appointment->payment_status = 'failed';
                            $appointment->appointment_status = 'cancelled';
                            $appointment->save();

                            AppointmentEmailService::sendPaymentFailedEmail($appointment);
                        }
                    }
                }
            }

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $e) {
            Log::error('Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }
}
