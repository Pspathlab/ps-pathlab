<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\PackageMapping;

class LabController extends Controller
{
    // public function show($url)
    // {
    //     $lab = Lab::with(['labTimings'])->where('url', $url)->firstOrFail();
    //     return view('patient.labs.show', compact('lab'));
    // }

	public function show($url)
	{
	    $lab = Lab::with([
	        'labTimings',
	        'labTestMappings.test',
	        'packageMappings.package'
	    ])
	    ->where('url', $url)
	    ->firstOrFail();

	    // ✅ Only active + public packages for this lab
	    $packageMappings = $lab->packageMappings()
	        ->where('status', 1)
	        ->where('is_public', 1)
	        ->get();

	    $branchIds = [];

		if (!empty($lab->our_branches)) {
		    $branchIds = array_filter(explode(',', $lab->our_branches));
		}

		$branches = \App\Models\Lab::whereIn('id', $branchIds)
		    ->where('status', 1)
		    ->get();


	    return view('patient.labs.show', compact('lab',  'branches', 'packageMappings'));
	}
}
