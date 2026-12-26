<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Lab;
use App\Models\Slider;
use App\Models\Category;
use App\Models\PackageCategory;

class HealthPackageController extends Controller
{
     // Show lab-wise packages
      public function index(Request $request)
    {
        $sliders = Slider::where('page', 'packages')->where('status', 1)->get();

        $categories = PackageCategory::where('status', true)->with('packageSubcategories')->get();
        $query = Package::where('is_public', 1);

        if ($request->filled('category')) {
            $requestedCategories = (array) $request->category;
            $query->where(function($q) use ($requestedCategories) {
                foreach ($requestedCategories as $cat) {
                    $q->orWhereJsonContains('category_ids', (string) $cat);
                }
            });
        }

        if ($request->filled('category_id')) {
            $catId = (string) $request->category_id;
            $query->whereJsonContains('category_ids', $catId);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where('package_name', 'LIKE', "%{$keyword}%");
        }
        
        if ($request->filled('subcategory')) {
            $requestedSubcategories = (array) $request->subcategory;
            $query->where(function($q) use ($requestedSubcategories) {
                foreach ($requestedSubcategories as $subcat) {
                    $q->orWhereJsonContains('subcategory_ids', (string) $subcat);
                }
            });
        }

        if ($request->sort == 'price_low_high') {
            $query->orderBy('offer_price', 'asc');
        } elseif ($request->sort == 'price_high_low') {
            $query->orderBy('offer_price', 'desc');
        } elseif ($request->sort == 'popular') {
            $query->orderBy('popular', 'desc');
        }

        $packages = $query->paginate(12);

        return view('patient.packages.index', compact('sliders', 'categories', 'packages'));
    }


}
