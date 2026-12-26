<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UhidService;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use App\Helpers\Msg91Helper;
use Illuminate\Support\Facades\Log;

class PatientAuthController extends Controller
{
    // ----------------------------
    // SHOW REGISTER PAGE
    // ----------------------------
    public function registerPage()
    {
        return view('patient.register'); // Make sure this file exists in /resources/views/patient/
    }

    // ----------------------------
    // VERIFY OTP
    // ----------------------------
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required',
            'otp' => 'required',
        ]);

        $sessionOtp = session('otp');
        $mobile = session('mobile');

        if ($request->otp != $sessionOtp) {
            return back()->with('error', 'Invalid OTP! Please try again.');
        }

        $patient = \App\Models\Patient::where('mobile', $mobile)->first();

        if (! $patient) {
            return back()->with('error', 'User not found.');
        }

        auth()->login($patient);

        return redirect()->route('patient.dashboard')
            ->with('success', 'Login Successful!');
    }

    // ----------------------------
    // REGISTER STORE
    // ----------------------------
    // public function registerStore(Request $request)
    // {
    //     $request->validate([
    //         'first_name' => 'required',
    //         'last_name' => 'required',
    //         'dob' => 'required',
    //         'gender' => 'required',
    //         'mobile' => 'required|digits:10|unique:patients,mobile',
    //         // 'country' => 'required',
    //         // 'state' => 'required',
    //         // 'city' => 'required',
    //     ]);

    //      // Generate UHID
   	// 	 $uhid = UhidService::generate();

    //     $patient = \App\Models\Patient::create([
    //     	'uhid' => $uhid,
    //         'title' => $request->title,
    //         'first_name' => $request->first_name,
    //         'middle_name' => $request->middle_name,
    //         'last_name' => $request->last_name,
    //         'dob' => $request->dob,
    //         'age' => $request->age,
    //         'gender' => $request->gender,
    //         'mobile' => $request->mobile,
    //         'alternate_mobile' => $request->alternate_mobile,
    //         'email' => $request->email,
    //         // 'country' => $request->country,
    //         // 'state' => $request->state,
    //         // 'city' => $request->city,
    //         'pin_code' => $request->pin_code,
    //         'full_address' => $request->full_address,
    //         'created_by' => "Self",
    //     ]);

    //     // auth()->login($patient);

    //     return redirect()->route('patient.dashboard')
    //         ->with('success', 'Registration successful! Please log in to continue.');
    // }


public function registerStore(Request $request)
{
    $request->validate([
        'first_name' => 'required',
        'last_name'  => 'required',
        'dob'        => 'required',
        'gender'     => 'required',
        'mobile'     => 'required|digits:10|unique:patients,mobile',
        'email'      => 'nullable|email',
    ]);

    // Generate UHID
    $uhid = UhidService::generate();

    // Generate OTP
    $otp = rand(100000, 999999);

    // Create Patient
    $patient = Patient::create([
        'uhid'             => $uhid,
        'title'            => $request->title,
        'first_name'       => $request->first_name,
        'middle_name'      => $request->middle_name,
        'last_name'        => $request->last_name,
        'dob'              => $request->dob,
        'age'              => $request->age,
        'gender'           => $request->gender,
        'mobile'           => $request->mobile,
        'alternate_mobile' => $request->alternate_mobile,
        'email'            => $request->email,
        'pin_code'         => $request->pin_code,
        'full_address'     => $request->full_address,
        'created_by'       => 'Self',
        'otp'              => $otp,
        'otp_expires_at'   => now()->addMinutes(5),
        'otp_verified'     => 0,
    ]);

    // Send OTP via MSG91
    $response = Msg91Helper::sendOtp($patient->mobile, $otp);

    session(['otp_mobile' => $patient->mobile]);

    Log::info('Registration OTP Response:', $response);

    if (($response['type'] ?? null) !== 'success' && ($response['status'] ?? null) !== 'success') {
        return back()
            ->withInput()
            ->with('error', 'OTP could not be sent. Please try again later.');
    }

    return redirect()
        ->route('patient.verifyOtpForm')
        ->with('mobile', $patient->mobile)
        ->with('success', 'OTP sent successfully.');
}

   public function storeAjax(Request $request)
    {
        try {
            $request->validate([
                'title'      => 'required',
                'first_name' => 'required',
                'last_name'  => 'required',
                'dob'        => 'required|date',
                'gender'     => 'required',
                'email'      => 'nullable|email',
            ]);
            $loggedInPatient = auth('patient')->user();
            $uhid = UhidService::generate();
            $patient = Patient::create([
                'uhid' => $uhid,
                'title' => $request->title,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name'  => $request->last_name,
                'dob'        => $request->dob,
                'age'        => Carbon::parse($request->dob)->age,
                'gender'     => $request->gender,
                'alternate_mobile' => $request->mobile,
                'mobile' => $loggedInPatient->mobile,
                'email'      => $request->email,
                // 'state'        => $loggedInPatient->state,
                // 'city'         => $loggedInPatient->city,
                'pin_code'     => $loggedInPatient->pin_code,
                'full_address' => $loggedInPatient->full_address,
                'created_by' => 'Self',
            ]);

            return response()->json([
                'success' => true,
                'html' => view('patient.partials.patient-card', compact('patient'))->render(),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

}
