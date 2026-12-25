<?php

namespace App\Services;

use Razorpay\Api\Api;
use App\Models\Appointment;
use Carbon\Carbon;

class PaymentService
{
    public static function createPaymentLink(Appointment $appointment, int $validMinutes = 15): array
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $amount = $appointment->total_price * 100; // in paise (₹1 = 100 paise)
    
        try {
            $link = $api->paymentLink->create([
                'amount' => $amount, 
                'currency' => 'INR',
                'accept_partial' => false,
                'description' => 'Payment for Health Test Appointment',
                'reference_id' => (string) $appointment->id,
                'expire_by' => Carbon::now()->addMinutes($validMinutes)->timestamp,
                'customer' => [
                    'name'    => $appointment->patient->name,
                    'email'   => $appointment->patient->email ?? 'noemail@example.com',
                    'contact' => $appointment->patient->mobile,
                ],
                'notify' => [
                    'sms' => false,
                    'email' => false,
                ],
                'callback_url' => url('/razorpay/callback/' . $appointment->id),
                'callback_method' => 'get',
                'notes' => [
                    'reference_id' => $appointment->id,   
                ],
            ]);

            return [
                'link' => $link['short_url'],
                'expires_at' => Carbon::now()->addMinutes($validMinutes),
                'payment_link_id' => $link['id'],
            ];
        } catch (\Exception $e) {
            // For local development, if offline or DNS fails, mock the payment link to allow testing
            if (app()->environment('local')) {
                return [
                    'link' => url('/razorpay/callback/' . $appointment->id . '?mock_success=1'),
                    'expires_at' => Carbon::now()->addMinutes($validMinutes),
                    'payment_link_id' => 'mock_link_' . uniqid(),
                ];
            }
            throw new \Exception('Failed to generate payment link: ' . $e->getMessage());
        }
    }
}
