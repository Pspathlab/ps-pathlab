<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;

class ContactController extends Controller
{
    public function index()
    {
        return view('patient.contact');
    }

	public function submit(Request $request)
	{
	    $save = CallCenterEnquiry::create([
	        'name'        => $request->full_name,
	        'email'       => $request->email,
	        'phone'       => $request->phone,
	        'message'     => $request->message,
	        'source_form' => 'contact_us',
	        'remark'      => null,
	        'partner'     => null,
	        'file_path'   => null,
	    ]);

	    return back()->with('success', 'Message sending is successful. Our team will assist you asap.');
	}

}
