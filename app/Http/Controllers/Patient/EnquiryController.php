<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|digits:10',
            'email'  => 'nullable|email',
            'message'=> 'nullable|string',
        ]);

         CallCenterEnquiry::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'message' => $request->message,
            'source_form'  => 'Enquiry Form',
        ]);

        return back()->with('success', 'Thank you! We will contact you soon.');
    }
}

