<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Lab;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $patientId = session('selected_patient_id');
        $selectedAddress = session('selected_address'); // ✅ ADD THIS

        if (!$patientId || empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Please select patient and tests');
        }

        $patient = Patient::findOrFail($patientId);

        $mrpTotal = collect($cart)->sum(fn ($item) => $item['mrp'] * $item['quantity']);
        $payableTotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $discount = $mrpTotal - $payableTotal;

        // 🔹 Fetch payment mode from lab of the first cart item
        $firstItem = reset($cart);
        $labId = $firstItem['lab_id'] ?? null;

        $paymentMode = 'both'; // default
        if ($labId) {
            $lab = Lab::find($labId);
            if ($lab) {
                $paymentMode = $lab->payment_mode; // cash / online / both
            }
        }

        return view('patient.checkout', compact(
            'cart',
            'patient',
            'selectedAddress', 
            'mrpTotal',
            'payableTotal',
            'discount',
            'paymentMode'
        ));
    }

}

