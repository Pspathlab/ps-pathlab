<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LabTestMapping;
use App\Models\Package;
use App\Models\PackageMapping;
use App\Models\Patient;
use App\Models\Test;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Add package or test to cart
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);

        // Bulk Add Tests & Packages by IDs (from selection bar / home page)
        if ($request->has('test_ids') || $request->has('package_ids')) {
            $testIds = (array) $request->input('test_ids', []);
            $packageIds = (array) $request->input('package_ids', []);
            $city = $request->input('city');
            $cart = session()->get('cart', []);

            // Check existing lab and schedule in cart
            $existingLabId = $request->input('requested_lab_id', null);
            $existingLabName = null;
            $existingServiceType = null;
            $existingCollectionDate = null;
            $existingCollectionTime = null;

            foreach ($cart as $item) {
                if (!empty($item['lab_id']) && !$existingLabId) {
                    $existingLabId = $item['lab_id'];
                    $existingLabName = $item['lab_name'];
                }
                if (!empty($item['service_type']) && !$existingServiceType) {
                    $existingServiceType = $item['service_type'];
                }
                if (!empty($item['collection_date']) && !$existingCollectionDate) {
                    $existingCollectionDate = $item['collection_date'];
                }
                if (!empty($item['collection_time']) && !$existingCollectionTime) {
                    $existingCollectionTime = $item['collection_time'];
                }
            }

            // Process Tests
            foreach ($testIds as $testId) {
                if (empty($testId)) continue;
                $test = Test::find($testId);
                if (!$test) continue;

                $mapping = null;
                if ($existingLabId) {
                    $mapping = LabTestMapping::with('lab')
                        ->where('test_id', $testId)
                        ->where('lab_id', $existingLabId)
                        ->where('is_active', 1)
                        ->where('is_public', 1)
                        ->first();
                }

                if (!$mapping && $city) {
                    $mapping = LabTestMapping::with('lab')
                        ->where('test_id', $testId)
                        ->where('is_active', 1)
                        ->where('is_public', 1)
                        ->whereHas('lab', function($l) use ($city) {
                            $l->whereRaw("FIND_IN_SET(?, city)", [$city])->where('status', 1)->where('booking_status', 1);
                        })
                        ->orderBy('offer_price', 'asc')
                        ->first();
                }

                if (!$mapping) {
                    $mapping = LabTestMapping::with('lab')
                        ->where('test_id', $testId)
                        ->where('is_active', 1)
                        ->where('is_public', 1)
                        ->orderBy('offer_price', 'asc')
                        ->first();
                }

                if ($mapping && !$existingLabId) {
                    $existingLabId = $mapping->lab_id;
                    $existingLabName = $mapping->lab?->name ?? null;
                }

                $key = $mapping ? 'test_'.$mapping->id : 'test_'.$test->id;
                $cart[$key] = [
                    'type' => 'test',
                    'test_id' => $test->id,
                    'name' => $test->test_name,
                    'price' => $mapping->offer_price ?? null,
                    'mrp' => $mapping->mrp_price ?? null,
                    'quantity' => 1,
                    'image' => $mapping?->lab?->logo ?? null,
                    'lab_id' => $mapping?->lab_id ?? null,
                    'lab_name' => $mapping?->lab?->name ?? null,
                    'lab_address' => $mapping?->lab?->address ?? null,
                    'lab_service_type' => $mapping ? trim($mapping->service_type) : null,
                    'service_type' => $existingServiceType,
                    'collection_date' => $existingCollectionDate,
                    'collection_time' => $existingCollectionTime,
                    'reporting_time' => format_reporting_time($mapping?->reporting_time ?? ($test->reporting_time ?? null)),
                    'test_preparation' => $mapping?->test_preparation ?? ($test->test_preparation ?? null),
                ];
            }

            // Process Packages
            foreach ($packageIds as $packageId) {
                if (empty($packageId)) continue;
                $package = Package::find($packageId);
                if (!$package) continue;

                $pMapping = null;
                if ($existingLabId) {
                    $pMapping = PackageMapping::with('lab')
                        ->where('package_id', $packageId)
                        ->where('lab_id', $existingLabId)
                        ->where('status', 1)
                        ->where('is_public', 1)
                        ->first();
                }

                if (!$pMapping && $city) {
                    $pMapping = PackageMapping::with('lab')
                        ->where('package_id', $packageId)
                        ->where('status', 1)
                        ->where('is_public', 1)
                        ->whereHas('lab', function($l) use ($city) {
                            $l->whereRaw("FIND_IN_SET(?, city)", [$city])->where('status', 1)->where('booking_status', 1);
                        })
                        ->orderBy('offer_price', 'asc')
                        ->first();
                }

                if (!$pMapping) {
                    $pMapping = PackageMapping::with('lab')
                        ->where('package_id', $packageId)
                        ->where('status', 1)
                        ->where('is_public', 1)
                        ->orderBy('offer_price', 'asc')
                        ->first();
                }

                if ($pMapping && !$existingLabId) {
                    $existingLabId = $pMapping->lab_id;
                    $existingLabName = $pMapping->lab?->name ?? null;
                }

                $key = $pMapping ? 'package_'.$package->id.'_lab_'.$pMapping->lab_id : 'package_'.$package->id;
                $cart[$key] = [
                    'type' => 'package',
                    'package_id' => $package->id,
                    'name' => $package->package_name,
                    'price' => $pMapping?->offer_price ?? ($package->offer_price ?? null),
                    'mrp' => $pMapping?->mrp_price ?? ($package->mrp_price ?? null),
                    'quantity' => 1,
                    'lab_id' => $pMapping?->lab_id ?? null,
                    'lab_name' => $pMapping?->lab?->name ?? null,
                    'lab_address' => $pMapping?->lab?->address ?? null,
                    'lab_service_type' => $pMapping ? trim($pMapping->service_type) : null,
                    'test_ids' => is_array($package->test_ids) ? $package->test_ids : ($package->tests ? $package->tests->pluck('id')->toArray() : []),
                    'service_type' => $existingServiceType,
                    'collection_date' => $existingCollectionDate,
                    'collection_time' => $existingCollectionTime,
                    'reporting_time' => format_reporting_time($pMapping?->reporting_time ?? ($package->reporting_time ?? null)),
                    'test_preparation' => $package->preparation ?? null,
                ];
            }

            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Selected items added to cart',
                'cart_count' => count(session('cart', [])),
            ]);
        }

        // Add Package WITHOUT Lab
        if ($request->has('package_id_only')) {
            $package = Package::findOrFail($request->package_id_only);

            $key = 'package_'.$package->id;
            $cart[$key] = [
                'type' => 'package',
                'package_id' => $package->id,
                'name' => $package->package_name,
                'price' => null,
                'mrp' => null,
                'quantity' => 1,
                'lab_id' => null,
                'lab_name' => null,
                'test_ids' => $package->packageMappings->pluck('test_id')->toArray(),
                'test_preparation' => $package->preparation ?? null,
            ];
            session()->put('cart', $cart);

            return response()->json(['success' => true, 'message' => 'Package added to cart', 'cart_count' => count($cart)]);
        }

        // Add Test WITHOUT Lab
        if ($request->has('test_id_only')) {
            $test = Test::findOrFail($request->test_id_only);

            $key = 'test_'.$test->id;
            $cart[$key] = [
                'type' => 'test',
                'test_id' => $test->id,
                'name' => $test->test_name,
                'price' => null,
                'mrp' => null,
                'quantity' => 1,
                'lab_id' => null,
                'lab_name' => null,
                'reporting_time' => format_reporting_time($test->reporting_time ?? null),
                'test_preparation' => $test->test_preparation ?? null,
            ];
            session()->put('cart', $cart);

            return response()->json(['success' => true, 'message' => 'Test added to cart', 'cart_count' => count($cart)]);
        }

        // ==========================
        // ADD PACKAGE WITH LAB (SAME LAB ONLY)
        // ==========================
        if ($request->has('package_id') && $request->has('package_mapping_id')) {

            $package = Package::findOrFail($request->package_id);

            $mapping = PackageMapping::with('lab')
                ->findOrFail($request->package_mapping_id);

            $cart = session()->get('cart', []);

            // 🔍 Detect existing lab in cart (package OR test)
            $existingLabId = null;
            $existingLabName = null;

            foreach ($cart as $item) {
                if (! empty($item['lab_id'])) {
                    $existingLabId = $item['lab_id'];
                    $existingLabName = $item['lab_name'];
                    break;
                }
            }

            // ❗ DIFFERENT LAB → trigger popup
            if ($existingLabId && $existingLabId != $mapping->lab_id) {

                $existingItems = collect($cart)
                    ->where('lab_id', $existingLabId)
                    ->pluck('name')
                    ->values();

                return response()->json([
                    'conflict' => true,
                    'type' => 'package',
                    'existing_lab' => $existingLabName,
                    'existing_items' => $existingItems,
                    'new_lab' => $mapping->lab->name,
                ]);
            }

            // ✅ SAME LAB → add package
            $key = 'package_'.$package->id.'_lab_'.$mapping->lab_id;

            $cart[$key] = [
                'type' => 'package',
                'package_id' => $package->id,
                'name' => $package->package_name,

                'price' => $mapping->offer_price ?? $package->offer_price,
                'mrp' => $mapping->mrp_price ?? $package->mrp_price,
                'quantity' => 1,

                'lab_id' => $mapping->lab_id,
                'lab_name' => $mapping->lab->name,
                'lab_address' => $mapping->lab->address,
                'lab_service_type' => trim($mapping->service_type),

                'test_ids' => $package->packageMappings->pluck('test_id')->toArray(),
                'service_type' => null,
                'test_preparation' => $package->preparation ?? null,
            ];

            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Package added to cart',
                'cart_count' => count($cart),
            ]);
        }

        // Add Tests & Packages by Mapping IDs
        if ($request->has('mapping_ids') || $request->has('package_mapping_ids')) {

            $mappingIds = (array) $request->input('mapping_ids', []);
            $packageMappingIds = (array) $request->input('package_mapping_ids', []);
            $cart = session()->get('cart', []);

            // Get existing lab_id from cart (if any)
            $existingLabId = null;
            $existingLabName = null;

            foreach ($cart as $item) {
                if (! empty($item['lab_id'])) {
                    $existingLabId = $item['lab_id'];
                    $existingLabName = $item['lab_name'];
                    break;
                }
            }

            // Process Test Mappings
            foreach ($mappingIds as $mappingId) {
                if (empty($mappingId)) continue;
                $mapping = LabTestMapping::with('test', 'lab')->find($mappingId);
                if (! $mapping) continue;

                // DIFFERENT LAB DETECTED
                if ($existingLabId && $existingLabId != $mapping->lab_id) {
                    $existingItems = collect($cart)
                        ->where('lab_id', $existingLabId)
                        ->pluck('name')
                        ->values();

                    return response()->json([
                        'conflict' => true,
                        'type' => 'test',
                        'existing_lab' => $existingLabName,
                        'existing_items' => $existingItems,
                        'new_lab' => $mapping->lab->name,
                    ]);
                }

                $existingLabId = $mapping->lab_id;
                $existingLabName = $mapping->lab->name;

                $key = 'test_'.$mapping->id;
                $cart[$key] = [
                    'type' => 'test',
                    'test_id' => $mapping->test_id,
                    'name' => $mapping->test->test_name,
                    'price' => $mapping->offer_price ?? 0,
                    'mrp' => $mapping->mrp_price ?? 0,
                    'quantity' => 1,
                    'image' => $mapping->lab->logo ?? null,
                    'lab_id' => $mapping->lab_id,
                    'lab_name' => $mapping->lab->name,
                    'lab_address' => $mapping->lab->address,
                    'lab_service_type' => trim($mapping->service_type),
                    'service_type' => null,
                    'reporting_time' => format_reporting_time($mapping->reporting_time ?? null),
                    'test_preparation' => $mapping->test_preparation ?? null,
                ];
            }

            // Process Package Mappings
            foreach ($packageMappingIds as $pMappingId) {
                if (empty($pMappingId)) continue;
                $pMapping = PackageMapping::with('package', 'lab')->find($pMappingId);
                if (! $pMapping) continue;

                // DIFFERENT LAB DETECTED
                if ($existingLabId && $existingLabId != $pMapping->lab_id) {
                    $existingItems = collect($cart)
                        ->where('lab_id', $existingLabId)
                        ->pluck('name')
                        ->values();

                    return response()->json([
                        'conflict' => true,
                        'type' => 'package',
                        'existing_lab' => $existingLabName,
                        'existing_items' => $existingItems,
                        'new_lab' => $pMapping->lab->name,
                    ]);
                }

                $existingLabId = $pMapping->lab_id;
                $existingLabName = $pMapping->lab->name;

                $package = $pMapping->package;
                $key = 'package_'.$package->id.'_lab_'.$pMapping->lab_id;

                $cart[$key] = [
                    'type' => 'package',
                    'package_id' => $package->id,
                    'name' => $package->package_name,
                    'price' => $pMapping->offer_price ?? $package->offer_price,
                    'mrp' => $pMapping->mrp_price ?? $package->mrp_price,
                    'quantity' => 1,
                    'lab_id' => $pMapping->lab_id,
                    'lab_name' => $pMapping->lab->name,
                    'lab_address' => $pMapping->lab->address,
                    'lab_service_type' => trim($pMapping->service_type),
                    'test_ids' => $package->packageMappings->pluck('test_id')->toArray(),
                    'service_type' => null,
                    'reporting_time' => format_reporting_time($pMapping->reporting_time ?? ($package->reporting_time ?? null)),
                    'test_preparation' => $package->preparation ?? null,
                ];
            }

            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Items added to cart',
                'cart_count' => count(session('cart', [])),
            ]);
        }

        return redirect()->back()->with('error', 'No item selected.');
    }

    // Show cart page
    public function index()
    {
        if (!auth('patient')->check()) {
            return redirect()->route('patient.login');
        }

        $cart = session()->get('cart', []);
        $mrpTotal = 0;
        $payableTotal = 0;

        foreach ($cart as $item) {
            $mrpTotal += ($item['mrp'] ?? 0) * $item['quantity'];
            $payableTotal += ($item['price'] ?? 0) * $item['quantity'];
        }

        $discount = $mrpTotal - $payableTotal;

        // ✅ LOAD PATIENTS
        $patients = collect();

        if (auth('patient')->check()) {
            $mobile = auth('patient')->user()->mobile;

            $patients = Patient::where('mobile', $mobile)->get();
        }

        $testsInCart = collect($cart)
            ->where('type', 'test')
            ->pluck('name');

        return view('patient.cart', compact(
            'cart',
            'mrpTotal',
            'payableTotal',
            'discount',
            'patients',
            'testsInCart'
        ));
    }

    // Remove item from cart
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $ids = explode(',', $id);
        $removed = false;

        foreach ($ids as $singleId) {
            if (isset($cart[$singleId])) {
                unset($cart[$singleId]);
                $removed = true;
            }
        }

        if ($removed) {
            session()->put('cart', $cart);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    // Update quantity
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int) $request->quantity);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function updateSlot(Request $request)
    {
        $request->validate([
            'cart_id' => 'required',
            'service_type' => 'nullable|string',
            'collection_date' => 'nullable|date',
            'collection_time' => 'nullable',
        ]);

        $cart = session()->get('cart', []);

        if (! isset($cart[$request->cart_id])) {
            return response()->json(['success' => false]);
        }

        if ($request->service_type) {
            $cart[$request->cart_id]['service_type'] = $request->service_type;
        }

        if ($request->collection_date) {
            $cart[$request->cart_id]['collection_date'] = $request->collection_date;
        }

        if ($request->collection_time) {
            $cart[$request->cart_id]['collection_time'] = $request->collection_time;
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }

    public function updateBatchSlots(Request $request)
    {
        $request->validate([
            'cart_ids' => 'required|array',
            'service_type' => 'nullable|string',
            'collection_date' => 'nullable|date',
            'collection_time' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);

        foreach ($request->cart_ids as $cartId) {
            if (isset($cart[$cartId])) {
                if ($request->service_type) {
                    $cart[$cartId]['service_type'] = $request->service_type;
                }
                if ($request->collection_date) {
                    $cart[$cartId]['collection_date'] = $request->collection_date;
                }
                if ($request->collection_time) {
                    $cart[$cartId]['collection_time'] = $request->collection_time;
                }
            }
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }

    public function selectPatient(Request $request)
    {
        $mobile = auth('patient')->user()->mobile;

        $patient = Patient::where('mobile', $mobile)
            ->where('id', $request->patient_id)
            ->firstOrFail();

        session()->put('selected_patient_id', $patient->id);

        return response()->json(['success' => true]);
    }

    public function byPatient($id)
    {
        return Address::where('patient_id', $id)
            ->orderByDesc('is_default')
            ->get();
    }

    public function selectAddress(Request $request)
    {
        $request->validate([
            'address_id' => 'required|string',
        ]);

        $addressId = $request->address_id;

        if (str_starts_with($addressId, 'addr_')) {

            $id = str_replace('addr_', '', $addressId);

            $address = \App\Models\Address::findOrFail($id);

            session([
                'selected_address' => [
                    'source' => 'addresses',
                    'id' => $address->id,
                    'full_address' => $address->full_address,
                    'city' => $address->city,
                    'pin_code' => $address->pin_code,
                ],
            ]);

        } elseif (str_starts_with($addressId, 'patient_')) {

            $id = str_replace('patient_', '', $addressId);

            $patient = Patient::findOrFail($id);

            session([
                'selected_address' => [
                    'source' => 'patient',
                    'id' => $patient->id,
                    'full_address' => $patient->full_address,
                    'city' => $patient->city,
                    'pin_code' => $patient->pin_code,
                ],
            ]);

        } else {
            return response()->json([
                'message' => 'Invalid address selection',
            ], 422);
        }

        return response()->json(['success' => true]);
    }

    public function getAvailableLabs()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['labs' => []]);
        }

        $testIds = collect($cart)->where('type', 'test')->pluck('test_id')->toArray();
        $packageIds = collect($cart)->where('type', 'package')->pluck('package_id')->toArray();

        // Start with all active labs
        $labsQuery = Lab::where('status', 1);

        // Filter labs that have all tests
        if (! empty($testIds)) {
            foreach ($testIds as $testId) {
                $labsQuery->whereHas('labTestMappings', function ($q) use ($testId) {
                    $q->where('test_id', $testId);
                });
            }
        }

        // Filter labs that have all packages
        if (! empty($packageIds)) {
            foreach ($packageIds as $packageId) {
                $labsQuery->whereHas('packageMappings', function ($q) use ($packageId) {
                    $q->where('package_id', $packageId);
                });
            }
        }

        $labs = $labsQuery->get();

        // Calculate total price for each lab
        $labsData = [];
        foreach ($labs as $lab) {
            $totalOfferPrice = 0;
            $totalMrpPrice = 0;

            foreach ($testIds as $testId) {
                $mapping = LabTestMapping::where('lab_id', $lab->id)->where('test_id', $testId)->first();
                if ($mapping) {
                    $totalOfferPrice += $mapping->offer_price;
                    $totalMrpPrice += $mapping->mrp_price ?? $mapping->offer_price;
                }
            }
            foreach ($packageIds as $packageId) {
                $mapping = PackageMapping::with('package')->where('lab_id', $lab->id)->where('package_id', $packageId)->first();
                if ($mapping) {
                    $pkgOffer = $mapping->offer_price ?? ($mapping->package ? ($mapping->package->offer_price ?? 0) : 0);
                    $pkgMrp = $mapping->mrp_price ?? ($mapping->package ? ($mapping->package->mrp_price ?? $pkgOffer) : $pkgOffer);
                    $totalOfferPrice += $pkgOffer;
                    $totalMrpPrice += $pkgMrp;
                }
            }

            $labsData[] = [
                'id' => $lab->id,
                'name' => $lab->name,
                'address' => $lab->address,
                'logo' => $lab->logo,
                'total_offer_price' => $totalOfferPrice,
                'total_mrp_price' => $totalMrpPrice,
            ];
        }

        return response()->json(['labs' => $labsData]);
    }

    public function applyLab(Request $request)
    {
        $request->validate(['lab_id' => 'required|integer']);
        $lab = Lab::findOrFail($request->lab_id);

        $cart = session()->get('cart', []);

        $newCart = [];
        foreach ($cart as $key => $item) {
            if ($item['type'] === 'test') {
                $mapping = LabTestMapping::where('lab_id', $lab->id)->where('test_id', $item['test_id'])->first();
                if (! $mapping) {
                    return response()->json(['success' => false, 'message' => 'Lab does not offer all items in cart.']);
                }

                $item['lab_id'] = $lab->id;
                $item['lab_name'] = $lab->name;
                $item['lab_address'] = $lab->address;
                $item['price'] = $mapping->offer_price;
                $item['mrp'] = $mapping->mrp_price ?? $mapping->offer_price;
                $item['lab_service_type'] = trim($mapping->service_type);
            } elseif ($item['type'] === 'package') {
                $mapping = PackageMapping::where('lab_id', $lab->id)->where('package_id', $item['package_id'])->first();
                if (! $mapping) {
                    return response()->json(['success' => false, 'message' => 'Lab does not offer all items in cart.']);
                }

                $item['lab_id'] = $lab->id;
                $item['lab_name'] = $lab->name;
                $item['lab_address'] = $lab->address;

                $package = Package::find($item['package_id']);
                $item['price'] = $mapping->offer_price ?? $package->offer_price;
                $item['mrp'] = $mapping->mrp_price ?? $package->mrp_price;
                $item['lab_service_type'] = trim($mapping->service_type);
            }
            $newCart[$key] = $item;
        }

        session()->put('cart', $newCart);

        return response()->json(['success' => true, 'message' => 'Lab applied to cart.']);
    }
}
