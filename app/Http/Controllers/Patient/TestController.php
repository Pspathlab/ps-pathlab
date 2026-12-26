<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;

class TestController extends Controller
{
    public function show(Request $request,$id)
    {
        $test = Test::with('labTestMappings.lab')->findOrFail($id);
        // Fetch packages where this test ID exists in test_ids JSON
        $packages = Package::where('status', 1)
            ->where('is_public', 1)
            ->whereJsonContains('test_ids', (string) $test->id)
            ->get();

        return view('patient.test-detail', compact('test', 'packages'));
    }

    public function submit(Request $request)
    {
        $save = CallCenterEnquiry::create([
            'name'        => $request->full_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'message'     => $request->message,
            'source_form' => 'Test Detail',
            'remark'      => null,
            'partner'     => null,
            'file_path'   => null,
        ]);

        return back()->with('success', 'Message sending is successful. Our team will assist you asap.');
    }


}

