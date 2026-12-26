<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;

class CityController extends Controller
{
     public function index()
    {
        $cities = City::orderBy('name')->paginate(30); // Pagination

        return view('patient.cities.index', compact('cities'));
    }
}
