<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CallCenterEnquiry;
use App\Models\City;
use App\Models\Lab;
use App\Models\Package;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Test;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Faq;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->get('city');
        $sliders = Slider::where('page', 'home')->where('status', 1)->get();
        $gallerySliders = Slider::where('page', 'gallery')->where('status', 1)->get();
        $reviews = Review::latest()->take(15)->get();
        $labsList = Lab::whereNotNull('logo')->get();
        $blogs = Blog::latest()->take(10)->get();
        $cities = City::latest()->take(6)->get();
        $packages = Package::where('popular', 1)
            ->whereHas('packageMappings', function ($q) {
                $q->where('is_public', 1);
            })
            ->with(['packageMappings' => function ($q) {
                $q->where('is_public', 1);
            }])
            ->get();

        $tests = Test::where('popular', 1)->where('show_to_public', 1)->with('labTestMappings')->get();

        // Dynamic popular searches for hero section (combining popular tests and packages)
        $popularTests = Test::where('popular', 1)
            ->where('show_to_public', 1)
            ->where('status', 1)
            ->take(4)
            ->get();

        $popularPkgs = Package::where('popular', 1)
            ->where('status', 1)
            ->where('is_public', 1)
            ->take(2)
            ->get();

        $popularSearches = collect();
        foreach ($popularTests as $t) {
            $popularSearches->push([
                'id'            => $t->id,
                'name'          => trim($t->test_name),
                'type'          => 'test',
                'department_id' => $t->department_id,
            ]);
        }
        foreach ($popularPkgs as $p) {
            $popularSearches->push([
                'id'   => $p->id,
                'name' => trim($p->package_name),
                'type' => 'package',
            ]);
        }

        $categories = \App\Models\PackageCategory::where('status', true)
            ->where('is_public', true)
            ->get();

        $healthConcerns = \App\Models\HealthConcern::where('status', 1)->get();
        $faqs = Faq::orderBy('id', 'ASC')->get();

        return view('patient.dashboard', compact('sliders', 'gallerySliders', 'packages', 'tests', 'city', 'reviews', 'labsList', 'blogs', 'cities', 'categories', 'healthConcerns', 'faqs', 'popularSearches'));
    }

    public function sliderEnquiry(Request $request)
    {
        CallCenterEnquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'source_form' => 'Slider popup',
        ]);

        return back()->with('success', 'Thank you! We will contact you soon.');
    }

    public function allLabs()
    {
        $labs = Lab::where('booking_status', 1)->get();
        
        return view('patient.all-labs', compact('labs'));
    }

    public function aboutUs()
    {
        $experts = \App\Models\Expert::where('status', 1)->get();
        return view('patient.aboutus', compact('experts'));
    }

    public function blogs(\Illuminate\Http\Request $request)
    {
        $featuredBlog = Blog::latest('posting_date')->first() ?? Blog::latest()->first();

        $query = Blog::latest('posting_date');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category !== 'All' && !empty($request->category)) {
            $query->where('category', $request->category);
        }
        
        $blogs = $query->paginate(9)->withQueryString();
        return view('patient.blog', compact('blogs', 'featuredBlog'));
    }
}
