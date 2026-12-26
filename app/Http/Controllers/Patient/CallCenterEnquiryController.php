<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;

class CallCenterEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'email'       => 'nullable|email|max:255',
            'message'     => 'nullable|string|max:1000',
            'source_form' => 'nullable|string|max:100',
        ]);

        CallCenterEnquiry::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'] ?? null,
            'phone'       => $validated['phone'],
            'message'     => $validated['message'] ?? 'Requested a callback for test assistance',
            'source_form' => $validated['source_form'] ?? 'Need Help Callback Banner',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'success' => true,
                'message' => 'Thank you! Your callback request has been received. Our health advisor will contact you shortly.'
            ]);
        }

        return back()->with('success', 'Thank you! Your callback request has been received. Our health advisor will contact you shortly.');
    }
}
