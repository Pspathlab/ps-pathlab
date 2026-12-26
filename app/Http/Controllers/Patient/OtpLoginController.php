<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Helpers\Msg91Helper;

class OtpLoginController extends Controller
{
    private function otpWasAccepted(array $response): bool
    {
        return ($response['type'] ?? null) === 'success'
            || ($response['status'] ?? null) === 'success';
    }

    protected function authenticated(Request $request, $user)
    {
        return redirect()->intended();
    }

    public function showLoginForm()
    {
        return view('patient.auth.login');
    }

    // Step 1: Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10'
        ]);

        $patient = Patient::where('mobile', $request->mobile)->first();

        if (! $patient) {
            return redirect()
                ->route('patient.register')
                ->withInput(['mobile' => $request->mobile])
                ->with([
                    'error' => 'Mobile number not registered. Please sign up.',
                    'mobile' => $request->mobile
                ]);
        }

        $otp = rand(100000, 999999);
        $patient->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        session(['otp_mobile' => $patient->mobile]);

        // Send OTP using MSG91 API
        $response = Msg91Helper::sendOtp($patient->mobile, $otp);

        Log::info("MSG91 API Response:", $response);

        if (! $this->otpWasAccepted($response)) {
            return back()
                ->withInput()
                ->with('error', 'OTP could not be sent. Please try again later.');
        }

        return redirect()->route('patient.verifyOtpForm')
            ->with('mobile', $patient->mobile)
            ->with('success', 'OTP sent successfully to your mobile number.');
    }

    // Step 2: Show OTP form
    public function showOtpForm(Request $request)
    {
        $mobile = session('mobile') ?? session('otp_mobile') ?? $request->query('mobile') ?? old('mobile');

        if (! $mobile) {
            return redirect()->route('patient.login')
                ->with('error', 'Please enter your mobile number to receive an OTP.');
        }

        $patient = Patient::where('mobile', $mobile)->first();

        $remainingSeconds = 300;
        if ($patient && $patient->otp_expires_at) {
            $remainingSeconds = max(0, Carbon::now()->diffInSeconds(Carbon::parse($patient->otp_expires_at), false));
        }

        return view('patient.auth.verify-otp', compact('mobile', 'remainingSeconds'));
    }

    // Resend OTP
    public function resendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10'
        ]);

        $patient = Patient::where('mobile', $request->mobile)->first();

        if (! $patient) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mobile number not registered. Please sign up.'
                ], 404);
            }

            return redirect()->route('patient.register')
                ->withInput(['mobile' => $request->mobile])
                ->with('error', 'Mobile number not registered. Please sign up.');
        }

        $otp = rand(100000, 999999);
        $patient->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        session(['otp_mobile' => $patient->mobile]);

        // Send OTP using MSG91 API
        $response = Msg91Helper::sendOtp($patient->mobile, $otp);

        Log::info("MSG91 Resend OTP Response:", $response);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => $this->otpWasAccepted($response),
                'message' => $this->otpWasAccepted($response)
                    ? 'A fresh OTP has been sent to your mobile number.'
                    : 'OTP could not be sent. Please try again later.',
                'remainingSeconds' => 300
            ], $this->otpWasAccepted($response) ? 200 : 502);
        }

        if (! $this->otpWasAccepted($response)) {
            return back()
                ->withInput()
                ->with('error', 'OTP could not be sent. Please try again later.');
        }

        return redirect()->route('patient.verifyOtpForm')
            ->with('mobile', $patient->mobile)
            ->with('success', 'A fresh OTP has been sent successfully.');
    }

    // Step 3: Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp' => 'required|digits:6',
        ]);

        $patient = Patient::where('mobile', $request->mobile)
            ->where('otp', $request->otp)
            ->first();

        if (! $patient) {
            return back()
                ->withInput()
                ->with('mobile', $request->mobile)
                ->withErrors(['otp' => 'Invalid OTP. Please check and try again.']);
        }

        if ($patient->otp_expires_at && Carbon::parse($patient->otp_expires_at)->isPast()) {
            return back()
                ->withInput()
                ->with('mobile', $request->mobile)
                ->withErrors(['otp' => 'OTP has expired. Please click Resend OTP to receive a new code.']);
        }

        // OTP success — Login patient
        Auth::guard('patient')->login($patient);

        // Clear OTP
        $patient->update([
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        session()->forget('otp_mobile');

        //return redirect()->route('patient.dashboard');
        return redirect()->route('patient.login.success');
    }

    public function logout()
    {
        Auth::guard('patient')->logout();
        return redirect()->route('patient.login');
    }
}


