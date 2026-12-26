<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class WhatsAppMessageService
{
    /**
     * Send appointment payment reminder via MSG91 WhatsApp bulk API.
     *
     * @param array $phoneNumbers List of recipient phone numbers (in international format without +)
     * @param string $patientName Name of the patient to substitute in the template
     * @param string $paymentLink URL for payment
     * @return \Illuminate\Http\Response
     */
    public function sendAppointmentReminder(array $phoneNumbers, string $patientName, string $paymentLink): Response
    {
        // Log payload for debugging
        Log::info('WhatsAppMessageService payload', ['phoneNumbers' => $phoneNumbers, 'patientName' => $patientName, 'paymentLink' => $paymentLink]);

        $payload = [
            "integrated_number" => config('services.msg91.whatsapp_integrated_number'),
            "content_type" => "template",
            "payload" => [
                "messaging_product" => "whatsapp",
                "type" => "template",
                "template" => [
                    "name" => config('services.msg91.whatsapp_template_name'),
                    "language" => [
                        "code" => "en",
                        "policy" => "deterministic",
                    ],
                    // Use namespace (template ID) from config
                    "namespace" => config('services.msg91.appointment_template_id'),
                    "to_and_components" => [
                        [
                            // Ensure phone numbers are strings without '+' and with country code
                            "to" => $phoneNumbers,
                            "components" => [
                                "body_patient_name" => [
                                    "type" => "text",
                                    "value" => $patientName,
                                    "parameter_name" => "patient_name",
                                ],
                                "body_payment_link" => [
                                    "type" => "text",
                                    "value" => $paymentLink,
                                    "parameter_name" => "payment_link",
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'authkey' => config('services.msg91.auth_key'),
        ])->post(config('services.msg91.whatsapp_url'), $payload);

        // Log response for troubleshooting
        Log::info('WhatsAppMessageService response', ['status' => $response->status(), 'body' => $response->body()]);

        return $response;
    }
}
