<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\Patient;

class AddressController extends Controller
{
    public function byPatient($patientId)
    {
        $list = collect();

        /* 1️⃣ Addresses table */
        $addresses = Address::where('patient_id', $patientId)->get();

        foreach ($addresses as $address) {
            $list->push([
                'id' => 'addr_' . $address->id,
                'tag' => $address->tag ?? 'Address',
                'full_address' => $address->full_address,
                'city' => $address->city,
                'pin_code' => $address->pin_code,
                'source' => 'addresses',
                'is_default' => $address->is_default ?? false,
            ]);
        }

        /* 2️⃣ Patient table address */
        $patient = Patient::find($patientId);

        if ($patient && $patient->full_address) {
            $list->push([
                'id' => 'patient_' . $patient->id,
                'tag' => 'Primary Address',
                'full_address' => $patient->full_address,
                'city' => $patient->city,
                'pin_code' => $patient->pin_code,
                'source' => 'patient',
                'is_default' => $addresses->isEmpty(), // default if no saved address
            ]);
        }

        return response()->json($list->values());
    }

    public function storeAjax(Request $request)
    {
        $request->validate([
            'patient_id'   => 'required|exists:patients,id',
            'tag'          => 'nullable|string',
            'full_address' => 'required|string',
            'city'         => 'required|string',
            'pin_code'     => 'required|string',
        ]);

        $address = Address::create([
            'patient_id'   => $request->patient_id,
            'tag'          => $request->tag,
            'full_address' => $request->full_address,
            'city'         => $request->city,
            'state'        => $request->state,
            'country'      => $request->country,
            'pin_code'     => $request->pin_code,
            'is_default'   => true,
        ]);

        // unset previous default
        Address::where('patient_id', $request->patient_id)
            ->where('id', '!=', $address->id)
            ->update(['is_default' => false]);

        return response()->json([
            'success' => true,
            'address' => $address
        ]);
    }
}

