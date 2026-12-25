<?php

namespace App\Http\Controllers\Webhook;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload    = $request->getContent();
        $signature  = $request->header('X-Razorpay-Signature');
        $secret     = env('RAZORPAY_WEBHOOK_SECRET');

        // Verify signature
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $event = $request->event;

        if ($event === 'payment_link.paid') {
            $linkId      = $request->payload['payment_link']['id'] ?? null;
            $referenceId = $request->payload['payment_link']['reference_id'] ?? null;

            if ($referenceId) {
                $appointment = Appointment::find($referenceId);
                if ($appointment) {
                    $appointment->payment_status = 'paid';
                    $appointment->save();
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
