<?php

namespace App\Helpers;

use App\Models\Appointment;
use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Msg91Helper
{
    private static function normalizeIndianMobiles($mobiles)
    {
        return collect(is_array($mobiles) ? $mobiles : [$mobiles])
            ->map(fn ($mobile) => preg_replace('/\D+/', '', (string) $mobile))
            ->map(fn ($mobile) => Str::startsWith($mobile, '91') && strlen($mobile) === 12 ? substr($mobile, 2) : $mobile)
            ->filter(fn ($mobile) => strlen($mobile) === 10)
            ->map(fn ($mobile) => "91{$mobile}")
            ->unique()
            ->values();
    }

    private static function responseData($response): array
    {
        return $response->json() ?? [
            'status' => $response->status(),
            'body' => $response->body(),
        ];
    }

    private static function logMsg91Response(string $type, array $context, $response, array $data): void
    {
        $payload = $context + [
            'http_status' => $response->status(),
            'response' => $data,
        ];

        $message = "MSG91 {$type} SMS response:";

        if ($response->failed() || (($data['type'] ?? null) === 'error')) {
            Log::error($message, $payload);

            return;
        }

        Log::info($message, $payload);
    }

    /**
     * Send OTP to a mobile number using MSG91
     */
    public static function sendOtp($mobile, $otp)
    {
        $authKey = config('services.msg91.auth_key');
        $templateId = config('services.msg91.otp_template_id');

        $url = "https://control.msg91.com/api/v5/flow/";

        if (blank($authKey) || blank($templateId)) {
            Log::error('MSG91 OTP SMS skipped: missing MSG91_AUTH_KEY or MSG91_TEMPLATE_ID.');

            return ['skipped' => true, 'reason' => 'missing_msg91_config'];
        }

        $mobileNumbers = self::normalizeIndianMobiles($mobile);

        if ($mobileNumbers->isEmpty()) {
            Log::warning('MSG91 OTP SMS skipped: no valid mobile number.');

            return ['skipped' => true, 'reason' => 'no_valid_mobile'];
        }

        $payload = [
            'template_id' => $templateId,
            'recipients' => $mobileNumbers
                ->map(fn ($mobile) => [
                    'mobiles' => $mobile,
                    'var' => $otp,
                ])
                ->all(),
        ];
  
        try {
            $caBundle = config('services.msg91.ca_bundle');

            $response = Http::withHeaders([
                'authkey' => $authKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->withOptions([
                'verify' => filled($caBundle) && is_file($caBundle) ? $caBundle : true,
            ])->post($url, $payload);

            $data = self::responseData($response);

            self::logMsg91Response('OTP', [], $response, $data);
            
            return $data;
        } catch (\Exception $e) {
            Log::error('MSG91 FLOW OTP exception: ' . $e->getMessage());

            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Send appointment booking confirmation SMS using an MSG91 flow template.
     */
    public static function sendAppointmentBooking($mobiles, Appointment $appointment): array
    {
        $authKey = env('MSG91_AUTH_KEY');
        $templateId =  env('MSG91_TEMPLATE_ID');

        if (blank($authKey) || blank($templateId)) {
            Log::warning('MSG91 appointment SMS skipped: missing MSG91_AUTH_KEY and MSG91_APPOINTMENT_TEMPLATE_ID/MSG91_TEMPLATE_ID.', [
                'appointment_id' => $appointment->id,
            ]);

            return ['skipped' => true, 'reason' => 'missing_msg91_config'];
        }

        $appointment->loadMissing(['patient', 'firstItem']);

        $mobileNumbers = self::normalizeIndianMobiles($mobiles);

        if ($mobileNumbers->isEmpty()) {
            Log::warning('MSG91 appointment SMS skipped: no valid mobile numbers.', [
                'appointment_id' => $appointment->id,
            ]);

            return ['skipped' => true, 'reason' => 'no_valid_mobile'];
        }

        $patientName = $appointment->patient?->name ?: 'Patient';
        $date = optional($appointment->firstItem?->preferred_date)->format('d-m-Y') ?: 'N/A';
        $time = $appointment->firstItem?->preferred_time ?: 'N/A';
        $amount = number_format((float) $appointment->total_price, 2, '.', '');
        $message = "Appointment #{$appointment->id} booked for {$patientName} on {$date} at {$time}. Amount Rs. {$amount}.";

        $recipients = $mobileNumbers
            ->map(fn ($mobile) => [
                'mobiles' => $mobile,
                'var' => $message,
                'var1' => (string) $appointment->id,
                'var2' => $patientName,
                'var3' => $date,
                'var4' => $time,
                'var5' => $amount,
                'appointment_id' => (string) $appointment->id,
                'patient_name' => $patientName,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'amount' => $amount,
            ])
            ->all();
       
        $payload = [
            'template_id' => $templateId,
            'recipients' => $recipients,
        ];

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->post('https://control.msg91.com/api/v5/flow/', $payload);

            $data = self::responseData($response);

            self::logMsg91Response('appointment', ['appointment_id' => $appointment->id], $response, $data);

            return $data;
        } catch (\Throwable $e) {
            Log::error('MSG91 appointment SMS exception: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
            ]);

            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Send billing booking confirmation SMS using an MSG91 flow template.
     */
    public static function sendBookingConfirmation($mobiles, Booking $booking): array
    {
        $authKey = env('MSG91_AUTH_KEY');
        $templateId = env('MSG91_BOOKING_TEMPLATE_ID') ?: env('MSG91_APPOINTMENT_TEMPLATE_ID') ?: env('MSG91_TEMPLATE_ID');

        if (blank($authKey) || blank($templateId)) {
            Log::warning('MSG91 booking SMS skipped: missing MSG91_AUTH_KEY and MSG91_BOOKING_TEMPLATE_ID/MSG91_APPOINTMENT_TEMPLATE_ID/MSG91_TEMPLATE_ID.', [
                'booking_id' => $booking->id,
            ]);

            return ['skipped' => true, 'reason' => 'missing_msg91_config'];
        }

        $booking->loadMissing(['patient', 'labCenter']);

        $mobileNumbers = self::normalizeIndianMobiles($mobiles);

        if ($mobileNumbers->isEmpty()) {
            Log::warning('MSG91 booking SMS skipped: no valid mobile numbers.', [
                'booking_id' => $booking->id,
            ]);

            return ['skipped' => true, 'reason' => 'no_valid_mobile'];
        }

        $patientName = $booking->patient?->name ?: 'Patient';
        $orderId = $booking->order_id ?: (string) $booking->id;
        $labName = $booking->labCenter?->name ?: 'PS Path Lab';
        $amount = number_format((float) $booking->sub_total, 2, '.', '');
        $message = "Booking #{$orderId} confirmed for {$patientName} at {$labName}. Amount Rs. {$amount}.";

        $recipients = $mobileNumbers
            ->map(fn ($mobile) => [
                'mobiles' => $mobile,
                'var' => $message,
                'var1' => $orderId,
                'var2' => $patientName,
                'var3' => $labName,
                'var4' => $amount,
                'booking_id' => $orderId,
                'patient_name' => $patientName,
                'lab_name' => $labName,
                'amount' => $amount,
            ])
            ->all();

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->post('https://control.msg91.com/api/v5/flow/', [
                'template_id' => $templateId,
                'recipients' => $recipients,
            ]);

            $data = self::responseData($response);

            self::logMsg91Response('booking', ['booking_id' => $booking->id], $response, $data);

            return $data;
        } catch (\Throwable $e) {
            Log::error('MSG91 booking SMS exception: ' . $e->getMessage(), [
                'booking_id' => $booking->id,
            ]);

            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Format custom text message for WhatsApp appointment confirmation.
     */
    public static function formatAppointmentWhatsappMessage(Appointment $appointment): string
    {
        $appointment->loadMissing(['patient', 'lab', 'firstItem']);

        if (blank($appointment->invoice_token)) {
            $appointment->invoice_token = (string) Str::uuid();
            $appointment->save();
        }

        $patientName = $appointment->patient?->name ?: 'Patient';
        $orderId = (string) ($appointment->order_id ?: $appointment->id);
        $date = optional($appointment->firstItem?->preferred_date)->format('d-m-Y') ?: 'N/A';
        $time = $appointment->firstItem?->preferred_time ?: 'N/A';
        $labName = $appointment->lab?->name ?: 'PS PathLab';
        $amount = number_format((float) $appointment->total_price, 2, '.', '');
        
        $paymentMethodLabel = $appointment->payment_method === 'pay_on_arrival'
            ? 'Pay Later (Pay on Arrival)'
            : 'Pay Now (Online)';

        $paymentStatusLabel = ucfirst((string) ($appointment->payment_status ?: 'pending'));
        $invoiceUrl = url("/invoice/{$appointment->invoice_token}");

        return "Dear {$patientName},\n\nYour appointment #{$orderId} with PSPathLab has been successfully confirmed!\n\n📋 *Booking Details:*\n📅 *Date:* {$date}\n⏰ *Time:* {$time}\n🏥 *Lab Center:* {$labName}\n💰 *Total Amount:* ₹{$amount}\n💳 *Payment Mode:* {$paymentMethodLabel}\n📊 *Payment Status:* {$paymentStatusLabel}\n\n📄 *View Invoice & Appointment Details:*\n{$invoiceUrl}\n\nIf you have any questions, please contact our support team. Thank you for choosing PSPathLab!";
    }

    /**
     * Send appointment booking confirmation and invoice details over WhatsApp via MSG91.
     */
    public static function sendAppointmentWhatsapp(Appointment $appointment, $mobiles = null): array
    {
        $authKey = config('services.msg91.auth_key') ?: env('MSG91_AUTH_KEY');
        $integratedNumber = config('services.msg91.whatsapp_integrated_number') ?: env('MSG91_WHATSAPP_INTEGRATED_NUMBER');
        $templateName = config('services.msg91.whatsapp_template_name') ?: env('MSG91_WHATSAPP_TEMPLATE_NAME') ?: config('services.msg91.appointment_template_id');
        $url = config('services.msg91.whatsapp_url') ?: 'https://control.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/';

        if (blank($authKey)) {
            Log::warning('MSG91 WhatsApp skipped: missing MSG91_AUTH_KEY.', [
                'appointment_id' => $appointment->id,
            ]);

            return ['skipped' => true, 'reason' => 'missing_msg91_auth_key'];
        }

        $appointment->loadMissing(['patient', 'lab', 'firstItem', 'items']);

        // Ensure invoice_token exists on appointment
        if (blank($appointment->invoice_token)) {
            $appointment->invoice_token = (string) Str::uuid();
            $appointment->save();
        }

        $targetMobiles = $mobiles ?: [
            $appointment->patient?->mobile,
            $appointment->patient?->alternate_mobile,
        ];

        $mobileNumbers = self::normalizeIndianMobiles($targetMobiles);

        if ($mobileNumbers->isEmpty()) {
            Log::warning('MSG91 WhatsApp skipped: no valid mobile numbers.', [
                'appointment_id' => $appointment->id,
            ]);

            return ['skipped' => true, 'reason' => 'no_valid_mobile'];
        }

        $patientName = $appointment->patient?->name ?: 'Patient';
        $orderId = (string) ($appointment->order_id ?: $appointment->id);
        $date = optional($appointment->firstItem?->preferred_date)->format('d-m-Y') ?: 'N/A';
        $time = $appointment->firstItem?->preferred_time ?: 'N/A';
        $labName = $appointment->lab?->name ?: 'PS PathLab';
        $amount = number_format((float) $appointment->total_price, 2, '.', '');
        
        $paymentMethodLabel = $appointment->payment_method === 'pay_on_arrival'
            ? 'Pay Later (Pay on Arrival)'
            : 'Pay Now (Online)';

        $paymentStatusLabel = ucfirst((string) ($appointment->payment_status ?: 'pending'));
        $invoiceUrl = url("/invoice/{$appointment->invoice_token}");

        $isFlowApi = Str::contains($url, '/flow');

        if ($isFlowApi) {
            $payload = [
                'template_id' => $templateName,
                'recipients' => $mobileNumbers
                    ->map(fn ($mobile) => [
                        'mobiles' => $mobile,
                        'var' => $patientName,
                        'var1' => $orderId,
                        'var2' => $date,
                        'var3' => $time,
                        'var4' => $labName,
                        'var5' => $amount,
                        'var6' => $paymentMethodLabel,
                        'var7' => $paymentStatusLabel,
                        'var8' => $invoiceUrl,
                        'patient_name' => $patientName,
                        'appointment_id' => $orderId,
                        'appointment_date' => $date,
                        'appointment_time' => $time,
                        'lab_name' => $labName,
                        'amount' => $amount,
                        'payment_method' => $paymentMethodLabel,
                        'payment_status' => $paymentStatusLabel,
                        'invoice_url' => $invoiceUrl,
                    ])
                    ->all(),
            ];
        } else {
            $payload = [
                'integrated_number' => $integratedNumber ?: '919876543210',
                'content_type' => 'template',
                'payload' => [
                    'to' => $mobileNumbers->first(),
                    'type' => 'template',
                    'template' => [
                        'name' => $templateName ?: 'appointment_confirmation_invoice',
                        'language' => [
                            'code' => 'en',
                            'policy' => 'deterministic',
                        ],
                        'components' => [
                            [
                                'type' => 'body',
                                'parameters' => [
                                    ['type' => 'text', 'text' => $patientName],
                                    ['type' => 'text', 'text' => $orderId],
                                    ['type' => 'text', 'text' => $date],
                                    ['type' => 'text', 'text' => $time],
                                    ['type' => 'text', 'text' => $labName],
                                    ['type' => 'text', 'text' => $amount],
                                    ['type' => 'text', 'text' => $paymentMethodLabel],
                                    ['type' => 'text', 'text' => $paymentStatusLabel],
                                    ['type' => 'text', 'text' => $invoiceUrl],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        }

        try {
            $response = Http::withHeaders([
                'authkey' => $authKey,
                'accept' => 'application/json',
                'content-type' => 'application/json',
            ])->post($url, $payload);

            $data = self::responseData($response);

            self::logMsg91Response('WhatsApp Appointment', ['appointment_id' => $appointment->id], $response, $data);

            return $data;
        } catch (\Throwable $e) {
            Log::error('MSG91 WhatsApp Appointment exception: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
            ]);

            return ['error' => $e->getMessage()];
        }
    }
}

