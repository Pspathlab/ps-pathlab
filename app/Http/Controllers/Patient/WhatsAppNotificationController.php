<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\WhatsAppMessageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class WhatsAppNotificationController extends Controller
{
    /**
     * Send appointment payment reminder via WhatsApp.
     *
     * Expects JSON payload with:
     * - phones: array of phone numbers (strings)
     * - patient_name: string
     * - payment_link: string
     */
    public function sendAppointmentReminder(Request $request)
    {
        $validated = $request->validate([
            'phones' => 'required|array|min:1',
            'phones.*' => 'required|string',
            'patient_name' => 'required|string',
            'payment_link' => 'required|url',
        ]);

        $service = app(WhatsAppMessageService::class);
        $response = $service->sendAppointmentReminder(
            $validated['phones'],
            $validated['patient_name'],
            $validated['payment_link']
        );

        return response()->json([
            'success' => $response->successful(),
            'status' => $response->status(),
            'data' => $response->json(),
        ], $response->status());
    }
}
