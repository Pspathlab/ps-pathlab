@php
use Illuminate\Support\Facades\DB;
use App\Models\Test;

$labs = collect();

$appointment_type = $appointment_type ?? null;
$items_test_ids = $items_test_ids ?? [];
$items_package_ids = $items_package_ids ?? [];
$selected_lab_id = $selected_lab_id ?? null;
$location = $location ?? null;

// Fetch labs only if location and test/package selected
if ($location && 
    (($appointment_type === 'lab_test' && !empty($items_test_ids)) ||
     ($appointment_type === 'health_package' && !empty($items_package_ids)))) {

    $query = DB::table('labs')
        ->where('labs.status', 1)
        ->where(function ($q) use ($location) {
            $q->where('labs.city', 'like', "%{$location}%")
              ->orWhere('labs.pincode', 'like', "%{$location}%")
              ->orWhere('labs.address', 'like', "%{$location}%")
              ->orWhere('labs.state', 'like', "%{$location}%");
        });

    // Lab Test Selection
    if ($appointment_type === 'lab_test' && !empty($items_test_ids)) {
        $query->join('lab_test_mappings', 'labs.id', '=', 'lab_test_mappings.lab_id')
              ->join('tests', 'lab_test_mappings.test_id', '=', 'tests.id')
              ->whereIn('lab_test_mappings.test_id', $items_test_ids)
              ->select(
                  'labs.id',
                  'labs.name',
                  'labs.address',
                  DB::raw('GROUP_CONCAT(tests.test_name SEPARATOR ",") as service_names'),
                  DB::raw('GROUP_CONCAT(tests.including_parameter SEPARATOR "||") as including_parameters'),
                  DB::raw('GROUP_CONCAT(lab_test_mappings.mrp_price SEPARATOR ",") as mrp_prices'),
                  DB::raw('GROUP_CONCAT(lab_test_mappings.offer_price SEPARATOR ",") as offer_prices'),
                  DB::raw('GROUP_CONCAT(lab_test_mappings.reporting_time SEPARATOR ",") as reporting_times'),
                  DB::raw('GROUP_CONCAT(lab_test_mappings.test_preparation SEPARATOR ",") as test_preparations'),
                  DB::raw('GROUP_CONCAT(lab_test_mappings.service_type SEPARATOR ",") as service_type')
              )
              ->groupBy('labs.id', 'labs.name', 'labs.address');
    }

    // Package Selection
    if ($appointment_type === 'health_package' && !empty($items_package_ids)) {
        $query->join('package_mappings', 'labs.id', '=', 'package_mappings.lab_id')
              ->join('packages', 'package_mappings.package_id', '=', 'packages.id')
              ->whereIn('package_mappings.package_id', $items_package_ids)
              ->select(
                  'labs.id',
                  'labs.name',
                  'labs.address',
                  DB::raw('GROUP_CONCAT(packages.package_name SEPARATOR ",") as service_names'),
                  DB::raw('GROUP_CONCAT(packages.mrp_price SEPARATOR ",") as mrp_prices'),
                  DB::raw('GROUP_CONCAT(packages.offer_price SEPARATOR ",") as offer_prices'),
                  DB::raw('GROUP_CONCAT(package_mappings.service_type SEPARATOR ",") as service_type'),
                  DB::raw('GROUP_CONCAT(packages.reporting_time SEPARATOR ",") as reporting_times'),
                  DB::raw('GROUP_CONCAT(packages.preparation SEPARATOR ",") as test_preparations'),
                  DB::raw('GROUP_CONCAT(packages.test_ids SEPARATOR "|") as package_test_ids') // JSON arrays separated by |
              )
              ->groupBy('labs.id', 'labs.name', 'labs.address');
    }

    $labs = $query->get();

    // Pre-fetch all test names for packages
    $all_test_ids = [];
    foreach ($labs as $lab) {
        if (!empty($lab->package_test_ids)) {
            foreach (explode('|', $lab->package_test_ids) as $json_ids) {
                $json_ids = trim($json_ids);
                $ids_array = json_decode($json_ids, true) ?? [];
                $all_test_ids = array_merge($all_test_ids, $ids_array);
            }
        }
    }
    $all_test_ids = array_map('intval', array_unique($all_test_ids));

    $test_names_map = [];
    if (!empty($all_test_ids)) {
        $test_names_map = Test::whereIn('id', $all_test_ids)
            ->pluck('test_name', 'id')
            ->toArray();
    }

    $test_data_map = Test::whereIn('id', $all_test_ids)
    ->get(['id', 'test_name', 'including_parameter'])
    ->mapWithKeys(function ($t) {
        return [
            $t->id => [
                'name' => $t->test_name,
                'including_parameter' => $t->including_parameter ?? [],
            ],
        ];
    });


}

@endphp

@if (!$location)
    <p class="text-sm text-gray-500">ℹ Enter a location to see labs.</p>
@elseif (($appointment_type === 'lab_test' && empty($items_test_ids)) || ($appointment_type === 'health_package' && empty($items_package_ids)))
    <p class="text-sm text-gray-500">ℹ Please select a {{ $appointment_type === 'lab_test' ? 'test' : 'package' }} first to see labs.</p>
@elseif ($labs->isEmpty())
    <p class="text-sm text-red-600">❌ No labs found for your selection.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
        @foreach ($labs as $lab)
            @php
$isSelected = (string)($appointment['lab_id'] ?? null) === (string)$lab->id;

                $services = explode(',', $lab->service_names);
                $mrps = explode(',', $lab->mrp_prices);
                $offers = explode(',', $lab->offer_prices);
                $reportings = isset($lab->reporting_times) ? explode(',', $lab->reporting_times) : [];
                $preparations = isset($lab->test_preparations) ? explode(',', $lab->test_preparations) : [];
                $service_types = isset($lab->service_type) ? explode(',', $lab->service_type) : [];
                $includingParams = isset($lab->including_parameters) ? explode('||', $lab->including_parameters) : [];

                // Fetch tests for packages using pre-fetched map
                $tests_in_package = [];
                if (!empty($lab->package_test_ids)) {
                    foreach (explode('|', $lab->package_test_ids) as $json_ids) {
                        $json_ids = trim($json_ids);
                        $ids_array = json_decode($json_ids, true) ?? [];
                        foreach ($ids_array as $id) {
                            $id = (int) $id;
                            if(isset($test_names_map[$id])) $tests_in_package[] = $test_names_map[$id];
                        }
                    }
                    $tests_in_package = array_unique($tests_in_package);
                }

            @endphp

            <div class="rounded-xl shadow-sm border p-4 transition {{ $isSelected ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white' }}">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $lab->name }}</h3>
                        <p class="text-md text-gray-600">Address - {{ $lab->address }}</p>
                    </div>

                    
 								@php
								    $labTotal = collect($offers)->filter()->map(fn($p) => (float)$p)->sum();
								    $mrpTotal = collect($mrps)->filter()->map(fn($p) => (float)$p)->sum();
								@endphp



								@if ($labTotal > 0)
								    <p class="mt-2 text-sm font-semibold text-green-700">
								        Total MRP Price: ₹{{ number_format($mrpTotal, 2) }}
								    </p>
								    <p class="mt-2 text-sm font-semibold text-green-700">
								        Total Offer Price: ₹{{ number_format($labTotal, 2) }}
								    </p>
								@endif

 <button 
    type="button"
    class="mt-2 px-4 py-2 rounded-lg font-semibold shadow-sm transition
           {{ $isSelected ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-blue-600 text-white hover:bg-blue-700' }}"
    wire:click="selectLab({{ $lab->id }})"
>
    {{ $isSelected ? '✓ Selected' : 'Select' }}
</button>





                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($services as $index => $service)
                    @php
$testList = [];
if (!empty($lab->package_test_ids)) {
    $packageIdsArray = explode('|', $lab->package_test_ids); // FIXED here
    $json_ids = $packageIdsArray[$index] ?? null;
    if ($json_ids) {
        $ids_array = json_decode(trim($json_ids), true) ?? [];
          foreach ($ids_array as $id) {
            $id = (int) $id;
            if (isset($test_data_map[$id])) {
                $testList[] = $test_data_map[$id]; 
            }
        }
    }
}
@endphp

                        <div class="relative group">
                            <span class="bg-blue-50 text-blue-800 text-md px-4 py-2 rounded-xl shadow-sm flex flex-col gap-1">
                                <span>{{ $service }}</span>
                                @if(isset($mrps[$index]) && isset($offers[$index]))
                                    <span class="text-gray-400 text-[15px]">MRP: ₹{{ $mrps[$index] }}</span>
                                    <span class="font-semibold text-green-700 text-md">Offer: ₹{{ $offers[$index] }}</span>
                                @endif
                       			@if(isset($service_types[$index]))
								    <span class="text-md font-semibold text-gray-600">
								        Lab/Home - {{ $service_types[$index] }}
								    </span>
								@endif
                                @if(isset($reportings[$index]))
                                    <span class="text-gray-600 font-semibold text-[15px]">Reporting Time - {{ format_reporting_time($reportings[$index]) }}</span>
                                @endif
                                @if(isset($preparations[$index]))
                                    <span class="text-gray-600 font-semibold text-[15px]">Preparation - {{ $preparations[$index] }}</span>
                                @endif
                                {{-- ✅ Show tests inside this package --}}
@if(!empty($testList))
    <div x-data="{ open: false }" class="mt-2">
        <button 
            @click="open = !open" 
            class="text-sm text-blue-600 font-medium flex items-center gap-1 focus:outline-none"
        >
            <span x-text="open ? 'Hide Tests in Package' : 'Show Tests in Package'"></span>
        </button>

        <div x-show="open" x-collapse class="mt-2">
            <div class="flex flex-col gap-2">
                @foreach($testList as $test)
                    <div>
                        <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-md">
                            {{ $test['name'] }}
                        </span>

                        @if(!empty($test['including_parameter']))
                            <div class="ml-4 flex flex-wrap gap-1 mt-1">parameter : 
                                @foreach($test['including_parameter'] as $param)
                                    <span class="inline-block bg-yellow-50 text-yellow-800 text-xs px-2 py-1 rounded-md">
                                       {{ $param['name'] ?? '' }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif



@if(isset($includingParams[$index]))
    @php
        $params = json_decode($includingParams[$index], true) ?? [];
    @endphp
    @if(!empty($params))
        <div class="mt-2">
            <span class="text-gray-600 font-semibold text-[15px]">parameter :</span>
            <div class="flex flex-wrap gap-1 mt-1">
                @foreach($params as $param)
                    <span class="inline-block bg-yellow-50 text-yellow-800 text-xs px-2 py-1 rounded-md">
                        {{ $param['name'] ?? '' }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif
@endif



                            </span>


                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

	@if (empty($appointment['lab_id']))
	    <p class="mt-2 text-xs text-amber-600">⚠ Please select a lab to continue.</p>
	@endif
@endif
