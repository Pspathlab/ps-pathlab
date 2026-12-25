<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;
use App\Models\PackageMapping;

class PackageController extends Controller
{
    public function packageDetails($id)
    {
        $package = Package::with(['packageMappings.test'])->findOrFail($id);

        return view('patient.package-details', compact('package'));
    }

    public function submit(Request $request)
    {
        $save = CallCenterEnquiry::create([
            'name'        => $request->full_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'message'     => $request->message,
            'source_form' => 'package Detail',
            'remark'      => null,
            'partner'     => null,
            'file_path'   => null,
        ]);

        return back()->with('success', 'Message sending is successful. Our team will assist you asap.');
    }

    public function packageLabs($packageId)
    {
        $package = Package::findOrFail($packageId);

        $labs = PackageMapping::with('lab')
            ->where('package_id', $packageId)
            ->where('status', 1)
            ->where('is_public', 1)
            ->get();

        return view('patient.packages.package-labs', compact('package', 'labs'));
    }

}

