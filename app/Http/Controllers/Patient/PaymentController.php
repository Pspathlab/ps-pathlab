<?php
namespace App\Http\Controllers\Patient;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Http\Controllers\Controller; 
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Models\Appointment;
use App\Models\AppointmentItem;
use App\Models\Test;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function initiate(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $order = $api->order->create([
            'receipt' => 'order_rcptid_' . time(),
            'amount' => $request->amount * 100, // amount in paise
            'currency' => 'INR',
        ]);

        return response()->json([
            'order_id' => $order['id'],
            'amount' => $order['amount'],
            'currency' => $order['currency'],
            'key' => config('services.razorpay.key'),
        ]);
    }
    public function success(Request $request)
    {
        DB::beginTransaction();

        try {

            // 🔐 VERIFY PAYMENT
            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            $cart = session()->get('cart', []);
            $patientId = session()->get('selected_patient_id');
            $selectedAddress = session()->get('selected_address');

            if (!$selectedAddress) {
                throw new \Exception('No address selected');
            }

            if (!$patientId || empty($cart)) {
                throw new \Exception('Invalid appointment session');
            }

            $patientAddressText = implode(', ', array_filter([
                $selectedAddress['full_address'] ?? null,
                $selectedAddress['landmark'] ?? null,
                $selectedAddress['city'] ?? null,
                $selectedAddress['state'] ?? null,
                $selectedAddress['pin_code'] ?? null,
            ]));


            // 🧮 TOTALS
            $totalMrp = 0;
            $subTotal = 0;

            foreach ($cart as $item) {
                $totalMrp += ($item['mrp'] ?? 0) * $item['quantity'];
                $subTotal += ($item['price'] ?? 0) * $item['quantity'];
            }

            $discount = $totalMrp - $subTotal;

            // 🏥 LAB
            $labId = collect($cart)->pluck('lab_id')->filter()->first();

            $hasPackage = collect($cart)->contains(fn ($i) => $i['type'] === 'package');

            $appointmentType = $hasPackage ? 'health_package' : 'lab_test';

            // 📌 CREATE APPOINTMENT
            $appointment = Appointment::create([
                'patient_id'       => $patientId,
                'appointment_type' => $appointmentType,
                'location'         => 'lab',
                'lab_id'           => $labId,
                'total_price'      => $subTotal,
                'discount'         => $discount,
                'order_id'         => $request->razorpay_order_id,
                'transaction_id'   => $request->razorpay_payment_id,
                'payment_method'   => 'pay_now',
                'payment_status'   => 'paid',
                'appointment_status' => 'confirmed',
                'patient_address'     => $patientAddressText,
                'created_by'       => null,
            ]);

            // 🧪 APPOINTMENT ITEMS
            foreach ($cart as $item) {

                AppointmentItem::create([
                    'appointment_id' => $appointment->id,
                    'item_type'      => $item['type'], // test / package
                    'item_id'        => $item['type'] === 'test'
                                            ? $item['test_id']
                                            : $item['package_id'],
                    'price'          => $item['price'],
                    'preferred_date' => $item['collection_date'] ?? null,
                    'preferred_time' => $item['collection_time'] ?? null,
                    'visit_type'     => $item['service_type'] ?? null,
                ]);
            }

            // 🧹 CLEAR CART
            session()->forget(['cart', 'selected_patient_id']);

            DB::commit();

            // Send confirmation email (with invoice because it is paid)
            try {
                dispatch(function () use ($appointment) {
                    \App\Services\AppointmentEmailService::sendConfirmationInvoice($appointment);
                })->afterResponse();
            } catch (\Exception $e) {
                \Log::error('Payment Success confirmation email failed: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                ]);
            }

            // Send WhatsApp confirmation
            try {
                dispatch(function () use ($appointment) {
                    \App\Helpers\Msg91Helper::sendAppointmentWhatsapp($appointment, [
                        $appointment->patient?->mobile,
                        $appointment->patient?->alternate_mobile,
                    ]);
                })->afterResponse();
            } catch (\Exception $e) {
                \Log::error('Payment Success WhatsApp message failed: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'appointment_id' => $appointment->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Appointment Payment Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function payOnArrival(Request $request)
    {
        DB::beginTransaction();
       
        try {
            $cart = session()->get('cart', []);
            $patientId = session()->get('selected_patient_id');
            $selectedAddress = session()->get('selected_address');

            if (!$patientId || empty($cart) || !$selectedAddress) {
                throw new \Exception('Invalid booking session');
            }

             // 🆔 GENERATE ORDER ID (MMYY + 001)
            $month = Carbon::now()->format('m'); // 01
            $year  = Carbon::now()->format('y'); // 26

            $prefix = $month . $year; // 0126

            $lastOrder = Appointment::where('order_id', 'like', $prefix . '%')
                ->orderBy('order_id', 'desc')
                ->lockForUpdate() // 🔒 VERY IMPORTANT
                ->first();

            $sequence = 1;

            if ($lastOrder) {
                $lastSequence = (int) substr($lastOrder->order_id, -3);
                $sequence = $lastSequence + 1;
            }

            $orderId = $prefix . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // 🧮 TOTALS
            $totalMrp = 0;
            $subTotal = 0;

            foreach ($cart as $item) {
                $totalMrp += ($item['mrp'] ?? 0) * $item['quantity'];
                $subTotal += ($item['price'] ?? 0) * $item['quantity'];
            }

            $discount = $totalMrp - $subTotal;

            // 🏥 LAB
            $labId = collect($cart)->pluck('lab_id')->filter()->first();

            // 📍 ADDRESS STRING
            $patientAddress = implode(', ', array_filter([
                $selectedAddress['full_address'] ?? null,
                $selectedAddress['landmark'] ?? null,
                $selectedAddress['city'] ?? null,
                $selectedAddress['state'] ?? null,
                $selectedAddress['pin_code'] ?? null,
            ]));

            $hasPackage = collect($cart)->contains(fn ($i) => $i['type'] === 'package');

            $appointmentType = $hasPackage ? 'health_package' : 'lab_test';

            // 📌 CREATE APPOINTMENT
            $appointment = Appointment::create([
                'patient_id'         => $patientId,
                'appointment_type'   => $appointmentType,
                'location'           => 'lab',
                'lab_id'             => $labId,
                'total_price'        => $subTotal,
                'discount'           => $discount,
                'payment_method'     => 'pay_on_arrival',
                'payment_status'     => 'pending',
                'appointment_status' => 'confirmed',
                'order_id'           => $orderId,
                'patient_address'    => $patientAddress,
                'created_by'         => null,
            ]);

            // 🧪 APPOINTMENT ITEMS
            foreach ($cart as $item) {
                AppointmentItem::create([
                    'appointment_id' => $appointment->id,
                    'item_type'      => $item['type'],
                    'item_id'        => $item['type'] === 'test'
                                        ? $item['test_id']
                                        : $item['package_id'],
                    'price'          => $item['price'],
                    'preferred_date' => $item['collection_date'] ?? null,
                    'preferred_time' => $item['collection_time'] ?? null,
                    'visit_type'     => $item['service_type'] ?? null,
                ]);
            }

            // Load patient relationship for payment link & email
            $appointment->load('patient');

            // Generate payment link (valid for 1 day / 1440 minutes)
            try {
                $meta = \App\Services\PaymentService::createPaymentLink($appointment, validMinutes: 1440);
                $appointment->payment_link = $meta['link'];
                $appointment->payment_link_expires_at = $meta['expires_at'];
                $appointment->save();
            } catch (\Exception $linkEx) {
                \Log::error('Pay on Arrival payment link generation failed: ' . $linkEx->getMessage(), [
                    'appointment_id' => $appointment->id,
                ]);
            }

            // 🧹 CLEAR SESSION
            session()->forget([
                'cart',
                'selected_patient_id',
                'selected_address'
            ]);

            DB::commit();

            // Send confirmation email (with payment options info since payment is pending)
            try {
                dispatch(function () use ($appointment) {
                    \App\Services\AppointmentEmailService::sendConfirmationInvoice($appointment);
                })->afterResponse();
            } catch (\Exception $emailEx) {
                \Log::error('Pay on Arrival confirmation email failed: ' . $emailEx->getMessage(), [
                    'appointment_id' => $appointment->id,
                ]);
            }

            // Send WhatsApp confirmation
            try {
                dispatch(function () use ($appointment) {
                    \App\Helpers\Msg91Helper::sendAppointmentWhatsapp($appointment, [
                        $appointment->patient?->mobile,
                        $appointment->patient?->alternate_mobile,
                    ]);
                })->afterResponse();
            } catch (\Exception $e) {
                \Log::error('Pay on Arrival WhatsApp message failed: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'appointment_id' => $appointment->id,
                'order_id' => $appointment->order_id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Pay on Arrival Error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
