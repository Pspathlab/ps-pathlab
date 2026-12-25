@extends('patient.layouts.app')
@section('title', 'Test Results')

@section('content')

<style>
    .selected-chip {
        background: #eef6ff;
        border: 1px solid #c6e2ff;
        padding: 6px 12px;
        border-radius: 25px;
        display: inline-flex;
        align-items: center;
        margin: 4px;
        font-size: 14px;
    }
    .selected-chip i {
        margin-left: 8px;
        cursor: pointer;
        color: #ff4d4d;
    }

    .lab-card {
        border: 2px solid #eef2f6;
        border-radius: 14px;
        padding: 20px;
        background: #fff;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.04);
        transition: all 0.25s ease;
        position: relative;
    }
    .lab-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        border-color: #cbd5e1;
    }
    .lab-card.selected-lab-card {
        border-color: #0076ce !important;
        background: #f8fbff !important;
        box-shadow: 0 8px 25px rgba(0, 118, 206, 0.15) !important;
    }
    .lab-card.selected-lab-card::before {
        content: 'Selected Lab';
        position: absolute;
        top: -11px;
        left: 20px;
        background: #0076ce;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 20px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        box-shadow: 0 2px 6px rgba(0, 118, 206, 0.3);
    }

    .lab-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }

    .price-box {
        font-size: 24px;
        font-weight: 700;
        color: #0076ce;
    }

    .lab-action-btn {
        transition: all 0.2s ease;
    }
    .lab-action-btn.is-continue-btn {
        background-color: #0076ce !important;
        border-color: #0076ce !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0, 118, 206, 0.3);
    }
    .lab-action-btn.is-continue-btn:hover {
        background-color: #005fa3 !important;
        border-color: #005fa3 !important;
        transform: translateY(-1px);
    }

    .test-detail-box {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 14px;
    }

    .accordion-button:not(.collapsed) {
        background-color: #e8f1ff !important;
        color: #0d6efd !important;
    }

    @keyframes pulseGlow {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 118, 206, 0.4); }
        50% { transform: scale(1.02); box-shadow: 0 0 0 10px rgba(0, 118, 206, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 118, 206, 0); }
    }
    .pulse-highlight {
        animation: pulseGlow 1.2s ease-in-out;
        border-color: #0076ce !important;
    }
</style>


<div class="container py-4">

    <!-- Back Button -->
    <a href="{{ route('tests.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="fa fa-arrow-left me-1"></i> Back to All Tests
    </a>

    <!-- Title -->
    <h3 class="mb-3 fw-bold text-dark">Your Selected Tests &amp; Packages</h3>

    <!-- Selected Chips -->
    <div class="mb-4">
        @foreach($selectedTests as $test)
            <span class="selected-chip" data-id="{{ $test->id }}" data-type="test">
                <i class="fa fa-flask text-primary me-1" style="font-size: 13px;"></i>
                {{ $test->test_name }}
                <a href="{{ route('test.show', $test->id) }}" class="ms-1 text-primary">
                    <i class="fa fa-external-link-alt" style="font-size: 11px;"></i>
                </a>
                <i class="fa fa-times remove-chip" data-id="{{ $test->id }}" data-type="test"></i>
            </span>
        @endforeach

        @if(isset($selectedPackages))
            @foreach($selectedPackages as $pkg)
                <span class="selected-chip" data-id="{{ $pkg->id }}" data-type="package" style="background: #fdf2f2; border-color: #fecaca;">
                    <i class="fa fa-box-open text-danger me-1" style="font-size: 13px;"></i>
                    {{ $pkg->package_name }}
                    <a href="{{ route('package.details', $pkg->id) }}" class="ms-1 text-danger">
                        <i class="fa fa-external-link-alt" style="font-size: 11px;"></i>
                    </a>
                    <i class="fa fa-times remove-chip" data-id="{{ $pkg->id }}" data-type="package"></i>
                </span>
            @endforeach
        @endif

        <!-- Add More Test Button -->
        <button id="addMoreTestBtn" class="btn btn-outline-primary ms-2 rounded-pill btn-sm">
            + Add more Test
        </button>
    </div>

    <!-- Hidden Search Container -->
    <div id="addMoreTestContainer" style="display:none;" class="mb-4">
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="addMoreTestSearch" class="form-control w-50" placeholder="Search and add tests..." style="flex:1;">
            <button id="showLabsBtn" class="btn btn-primary" style="display:none;">
                Continue
            </button>
        </div>
        <div id="searchResults" class="mt-2"></div>
    </div>
    <hr>

    <h4 class="mb-4 fw-bold text-dark">Available Labs</h4>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <input type="text" id="labSearch" class="form-control w-50" placeholder="Search labs by name..." style="min-width: 250px;">

        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">Sort by Price: </span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="sortLow" title="Low to High">
                <i class="fa fa-arrow-up me-1"></i> Low
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="sortHigh" title="High to Low">
                <i class="fa fa-arrow-down me-1"></i> High
            </button>
        </div>
    </div>

    @forelse($labs as $lab)
        @php
            $testTotal = $lab->labTestMappings ? $lab->labTestMappings->sum('offer_price') : 0;
            $pkgTotal = 0;
            if ($lab->packageMappings) {
                foreach ($lab->packageMappings as $pMap) {
                    $pkgPrice = $pMap->offer_price ?? ($pMap->package ? ($pMap->package->offer_price ?? ($pMap->package->price ?? 0)) : 0);
                    $pkgTotal += (float)$pkgPrice;
                }
            }
            $totalPrice = $testTotal + $pkgTotal;
            $testMappingIds = $lab->labTestMappings ? $lab->labTestMappings->pluck('id')->values()->toJson() : '[]';
            $packageMappingIds = $lab->packageMappings ? $lab->packageMappings->pluck('id')->values()->toJson() : '[]';
        @endphp
        <div class="lab-card" data-name="{{ strtolower($lab->name) }}" data-price="{{ $totalPrice }}">

            <div class="row align-items-center g-3">

                <!-- Lab logo -->
                <div class="col-md-2 text-center">
                    <!--@if($lab->logo)-->
                    <!--    <img src="{{ asset('storage/' . $lab->logo) }}" class="lab-logo mb-2" alt="Lab Logo" style="max-height: 55px; width: auto;">-->
                    <!--@else-->
                    <!--    <div class="rounded-circle bg-light text-primary fw-bold mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; font-size: 20px;">-->
                    <!--        {{ substr($lab->name, 0, 1) }}-->
                    <!--    </div>-->
                    <!--@endif-->
                    <div class="fw-bold my-1 text-dark">{{ $lab->name }}
                        <a href="{{ route('lab.show', $lab->url) }}" class="ms-1 text-primary"><i class="fa fa-external-link-alt" style="font-size: 11px;"></i></a>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small my-2">
                        <i class="fas fa-map-marker-alt text-danger me-1"></i> 
                        {{ $lab->address }}
                    </div>
                    <!-- Toggle Timings Button -->
                    <button class="btn btn-outline-primary btn-sm mb-2 toggle-timings rounded-pill px-3"
                            data-target="#timings-{{ $lab->id }}">
                        View Timings
                    </button>

                    <!-- Timings Box -->
                    <div id="timings-{{ $lab->id }}" class="timings-box" style="display:none;">
                        <div class="fw-bold mb-2">Timings</div>

                        @if(!empty($lab->labTimings) && $lab->labTimings->count() > 0)
                            @foreach($lab->labTimings as $time)
                                <div class="text-muted small mb-1">
                                    <strong>{{ $time->day }}:</strong>
                                    @if($time->is_closed)
                                        <span class="text-danger">Closed</span>
                                    @else
                                        @php
                                            $slots = is_string($time->slots)
                                                ? json_decode($time->slots, true)
                                                : $time->slots;
                                        @endphp
                                        @if(!empty($slots))
                                            @foreach($slots as $slot)
                                                <div>
                                                   {{ \Carbon\Carbon::parse($slot['open'])->format('g:i A') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($slot['close'])->format('g:i A') }}
                                                </div>
                                            @endforeach
                                        @else
                                            <span>Closed</span>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="text-muted small">No Timing Data Available</div>
                        @endif
                    </div>
                </div>

                <div class="col-md-2">
                    @php
                        $reportingTimes = $lab->labTestMappings ? $lab->labTestMappings->pluck('reporting_time')->filter()->unique() : collect();
                    @endphp
                    @if($reportingTimes->count() > 0)
                        <div class="fw-bold mb-2 small text-dark">Report Time</div>  
                        @foreach($reportingTimes as $time)
                            <div class="text-muted small my-1"><i class="fa-regular fa-clock me-1 text-primary"></i> {{ $time }}</div>
                        @endforeach
                    @endif
                </div>

                <!-- Test Breakdown -->
                <div class="col-md-3">
                    <div class="accordion" id="accordion{{ $lab->id }}">
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header" id="headingTest{{ $lab->id }}">
                                <button class="accordion-button collapsed py-2 rounded-3" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseTest{{ $lab->id }}">
                                    Items Included ({{ ($lab->labTestMappings ? $lab->labTestMappings->count() : 0) + ($lab->packageMappings ? $lab->packageMappings->count() : 0) }})
                                </button>
                            </h2>
                            <div id="collapseTest{{ $lab->id }}"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#accordion{{ $lab->id }}">
                                <div class="accordion-body p-2">

                                    @if($lab->labTestMappings)
                                        @foreach($lab->labTestMappings as $mapping)
                                            <div class="test-detail-box mb-2 p-2 bg-light rounded">
                                                <div class="fw-bold small text-dark"><i class="fa fa-flask text-primary me-1"></i> {{ $mapping->test->test_name }}</div>
                                                @if($mapping->offer_price)
                                                    <div class="text-primary fw-semibold small">
                                                        ₹{{ number_format($mapping->offer_price) }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif

                                    @if($lab->packageMappings)
                                        @foreach($lab->packageMappings as $pMap)
                                            @php
                                                $pkgPrice = $pMap->offer_price ?? ($pMap->package ? ($pMap->package->offer_price ?? ($pMap->package->price ?? 0)) : 0);
                                            @endphp
                                            <div class="test-detail-box mb-2 p-2 bg-light rounded">
                                                <div class="fw-bold small text-danger"><i class="fa fa-box-open text-danger me-1"></i> {{ $pMap->package->package_name ?? 'Package' }}</div>
                                                @if($pkgPrice > 0)
                                                    <div class="text-danger fw-semibold small">
                                                        ₹{{ number_format($pkgPrice) }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price + Select Lab Action -->
                <div class="col-md-2 text-end">
                    <div class="price-box mb-2">
                        ₹{{ number_format($totalPrice) }}
                    </div>

                    <button type="button"
                            class="btn btn-outline-primary lab-action-btn fw-semibold w-100 rounded-pill py-2"
                            onclick="handleLabSelection(this, {{ $lab->id }}, {{ $testMappingIds }}, {{ $packageMappingIds }}, {{ $totalPrice }})">
                        <i class="fa fa-circle-check me-1"></i> Select Lab
                    </button>
                </div>
            </div>

        </div>

    @empty
        <div class="alert alert-warning py-4 text-center">
            <i class="fa fa-triangle-exclamation fa-2x mb-2 text-warning"></i>
            <h5>No labs found for selected items in this location.</h5>
            <p class="text-muted small mb-3">Try clearing or changing filters, or browsing other available tests.</p>
            <a href="{{ route('tests.index') }}" class="btn btn-outline-primary btn-sm rounded-pill">Browse All Tests</a>
        </div>
    @endforelse

</div>

@php
    $currentTestsData = $selectedTests->map(function($t) use ($labs) {
        $minPrice = 0;
        foreach ($labs as $l) {
            if ($l->labTestMappings) {
                $m = $l->labTestMappings->firstWhere('test_id', $t->id);
                if ($m && $m->offer_price && ($minPrice == 0 || $m->offer_price < $minPrice)) {
                    $minPrice = $m->offer_price;
                }
            }
        }
        return [
            'id' => (string)$t->id,
            'name' => $t->test_name,
            'type' => 'test',
            'price' => $minPrice > 0 ? (float)$minPrice : (float)($t->price ?? 0)
        ];
    })->values()->all();

    $currentPackagesData = (isset($selectedPackages) ? $selectedPackages : collect())->map(function($p) use ($labs) {
        $minPrice = 0;
        foreach ($labs as $l) {
            if ($l->packageMappings) {
                $m = $l->packageMappings->firstWhere('package_id', $p->id);
                $pPrice = ($m && $m->offer_price) ? $m->offer_price : ($p->offer_price ?? $p->price ?? 0);
                if ($pPrice && ($minPrice == 0 || $pPrice < $minPrice)) {
                    $minPrice = $pPrice;
                }
            }
        }
        return [
            'id' => (string)$p->id,
            'name' => $p->package_name,
            'type' => 'package',
            'price' => $minPrice > 0 ? (float)$minPrice : (float)($p->offer_price ?? $p->price ?? 0)
        ];
    })->values()->all();

    $allTestsData = \App\Models\Test::select('id', 'test_name')->where('status', 1)->where('show_to_public', 1)->get()->toArray();
@endphp

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Sync local storage with current view state
    const currentTests = {!! json_encode($currentTestsData) !!};
    const currentPackages = {!! json_encode($currentPackagesData) !!};
    const combined = [...currentTests, ...currentPackages];

    if (typeof saveSelectedItems === 'function' && combined.length > 0) {
        saveSelectedItems(combined);
        syncSelectionUI();
    }

    // Toggle timings
    document.querySelectorAll('.toggle-timings').forEach(function (btn) {
        btn.addEventListener('click', function () {
            let target = document.querySelector(btn.dataset.target);
            if (target.style.display === "none") {
                target.style.display = "block";
                btn.innerText = "Hide Timings";
            } else {
                target.style.display = "none";
                btn.innerText = "View Timings";
            }
        });
    });

    // Remove chips
    document.querySelectorAll('.remove-chip').forEach(btn => {
        btn.addEventListener('click', function () {
            let removeId = this.dataset.id.toString();
            let removeType = this.dataset.type || 'test';

            if (typeof removeItemSelection === 'function') {
                removeItemSelection(removeId, removeType);
            }

            let items = typeof getSelectedItems === 'function' ? getSelectedItems() : [];
            let testIds = items.filter(i => i.type === 'test').map(i => i.id);
            let packageIds = items.filter(i => i.type === 'package').map(i => i.id);

            if (testIds.length === 0 && packageIds.length === 0) {
                window.location.href = "{{ route('tests.index') }}";
                return;
            }

            let city = localStorage.getItem('selectedCity') || 'Delhi';
            let baseUrl = "{{ route('tests.results') }}";
            let newUrl = baseUrl + `?city=${encodeURIComponent(city)}`;
            if (testIds.length > 0) newUrl += `&items=${testIds.join(',')}`;
            if (packageIds.length > 0) newUrl += `&packages=${packageIds.join(',')}`;

            window.location.href = newUrl;
        });
    });

    // Lab search & filter
    const searchInput = document.getElementById('labSearch');
    const sortLow = document.getElementById('sortLow');
    const sortHigh = document.getElementById('sortHigh');
    const labContainer = document.querySelector('.container');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase().trim();
            document.querySelectorAll('.lab-card').forEach(card => {
                const name = card.dataset.name || '';
                card.style.display = name.includes(searchTerm) ? 'block' : 'none';
            });
        });
    }

    if (sortLow && labContainer) {
        sortLow.addEventListener('click', () => {
            let labs = Array.from(document.querySelectorAll('.lab-card'));
            labs.sort((a, b) => parseFloat(a.dataset.price || 0) - parseFloat(b.dataset.price || 0));
            labs.forEach(card => labContainer.appendChild(card));
        });
    }

    if (sortHigh && labContainer) {
        sortHigh.addEventListener('click', () => {
            let labs = Array.from(document.querySelectorAll('.lab-card'));
            labs.sort((a, b) => parseFloat(b.dataset.price || 0) - parseFloat(a.dataset.price || 0));
            labs.forEach(card => labContainer.appendChild(card));
        });
    }

    // Add more test search
    const addMoreBtn = document.getElementById('addMoreTestBtn');
    const addMoreContainer = document.getElementById('addMoreTestContainer');
    const addMoreSearch = document.getElementById('addMoreTestSearch');
    const searchResults = document.getElementById('searchResults');
    const showLabsBtn = document.getElementById('showLabsBtn');

    if (addMoreBtn && addMoreContainer && addMoreSearch) {
        addMoreBtn.addEventListener('click', () => {
            addMoreContainer.style.display = addMoreContainer.style.display === 'none' ? 'block' : 'none';
            addMoreSearch.focus();
        });

        const allTests = {!! json_encode($allTestsData) !!};

        addMoreSearch.addEventListener('keyup', () => {
            const query = addMoreSearch.value.toLowerCase().trim();
            searchResults.innerHTML = '';
            if (query.length < 1) return;

            const items = typeof getSelectedItems === 'function' ? getSelectedItems() : [];
            const selectedIds = items.map(i => i.id.toString());
            const matches = allTests.filter(test => test.test_name.toLowerCase().includes(query));

            matches.forEach(test => {
                const testDiv = document.createElement('div');
                testDiv.classList.add('p-2', 'border', 'mb-1', 'rounded', 'd-flex', 'justify-content-between', 'align-items-center');
                testDiv.style.cursor = 'pointer';
                testDiv.innerHTML = `<span>${escapeHtml(test.test_name)}</span>`;

                if (selectedIds.includes(test.id.toString())) {
                    testDiv.style.opacity = '0.5';
                    testDiv.innerHTML += '<span class="badge bg-secondary">Added</span>';
                } else {
                    testDiv.innerHTML += '<span class="badge bg-primary">+ Add</span>';
                    testDiv.addEventListener('click', () => {
                        if (typeof toggleItemSelection === 'function') {
                            toggleItemSelection(test.id, test.test_name, 'test');
                        }
                        addMoreSearch.value = '';
                        searchResults.innerHTML = '';
                        showLabsBtn.style.display = 'block';
                    });
                }

                searchResults.appendChild(testDiv);
            });
        });

        showLabsBtn.addEventListener('click', () => {
            if (typeof redirectToChooseLab === 'function') {
                redirectToChooseLab();
            }
        });
    }
});

let selectedLabId = null;

function handleLabSelection(btn, labId, mappingIds, packageMappingIds = [], price = 0) {
    const card = btn ? btn.closest('.lab-card') : document.querySelector(`.lab-card[data-lab-id="${labId}"]`);
    const isAlreadyContinue = btn && btn.classList.contains('is-continue-btn');

    // If this lab is already selected and user clicks Continue, proceed to cart
    if (isAlreadyContinue || selectedLabId === labId) {
        submitLabToCart(btn, mappingIds, packageMappingIds);
        return;
    }

    // Set active lab id
    selectedLabId = labId;

    // Reset all other lab cards & buttons to 'Select Lab'
    document.querySelectorAll('.lab-card').forEach(c => {
        c.classList.remove('selected-lab-card');
        const b = c.querySelector('.lab-action-btn');
        if (b) {
            b.classList.remove('btn-primary', 'is-continue-btn');
            b.classList.add('btn-outline-primary');
            b.innerHTML = '<i class="fa fa-circle-check me-1"></i> Select Lab';
        }
    });

    // Mark clicked card as selected and update its button to 'Continue'
    let labName = 'Lab';
    if (card) {
        card.classList.add('selected-lab-card');
        const nameEl = card.querySelector('.fw-bold.text-dark');
        if (nameEl) labName = nameEl.innerText.split('\n')[0].trim();
    }
    if (btn) {
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary', 'is-continue-btn');
        btn.innerHTML = 'Continue <i class="fa fa-arrow-right ms-1"></i>';
    }

    // Save temp lab selection to localStorage for continuity across pages
    localStorage.setItem('temp_selected_lab_id', labId);
    localStorage.setItem('temp_selected_lab_name', labName);

    // Update floating bottom selection bar button to 'Continue Booking' and display total price
    if (typeof updateFloatingBarAction === 'function') {
        updateFloatingBarAction('continue_booking', {
            labId: labId,
            mappingIds: mappingIds,
            packageMappingIds: packageMappingIds,
            price: price
        });
    }
}

function submitLabToCart(btn, mappingIds, packageMappingIds = []) {
    const floatingBtn = document.getElementById('floatingChooseLabBtn');
    const cardBtn = document.querySelector('.lab-card.selected-lab-card .lab-action-btn') || btn;

    const originalCardHtml = cardBtn ? cardBtn.innerHTML : 'Continue';
    const originalFloatingHtml = floatingBtn ? floatingBtn.innerHTML : 'Continue Booking';

    if (cardBtn) {
        cardBtn.disabled = true;
        cardBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';
    }
    if (floatingBtn) {
        floatingBtn.disabled = true;
        floatingBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Adding...';
    }

    @guest('patient')
        localStorage.setItem("intended_url", "{{ route('cart.index') }}");
        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                mapping_ids: mappingIds,
                package_mapping_ids: packageMappingIds
            })
        })
        .finally(() => {
            if (typeof clearAllSelection === 'function') {
                clearAllSelection();
            } else {
                localStorage.removeItem('selected_lab_items');
            }
            window.location.href = "{{ route('patient.login') }}";
        });
        return;
    @else
        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                mapping_ids: mappingIds,
                package_mapping_ids: packageMappingIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear selection storage after successfully adding to cart
                if (typeof clearAllSelection === 'function') {
                    clearAllSelection();
                } else {
                    localStorage.removeItem('selected_lab_items');
                }
                localStorage.removeItem('temp_selected_lab_id');
                localStorage.removeItem('temp_selected_lab_name');

                document.querySelectorAll('.cartCountBadge').forEach(badge => {
                    badge.textContent = data.cart_count;
                });

                window.location.href = "{{ route('cart.index') }}";
            } else if (data.conflict) {
                if (cardBtn) { cardBtn.disabled = false; cardBtn.innerHTML = originalCardHtml; }
                if (floatingBtn) { floatingBtn.disabled = false; floatingBtn.innerHTML = originalFloatingHtml; }
                if (confirm(`Your cart already contains items from "${data.existing_lab}". Do you want to clear your cart and select "${data.new_lab}"?`)) {
                    clearCartAndAddItems(btn, mappingIds, packageMappingIds);
                }
            } else {
                if (cardBtn) { cardBtn.disabled = false; cardBtn.innerHTML = originalCardHtml; }
                if (floatingBtn) { floatingBtn.disabled = false; floatingBtn.innerHTML = originalFloatingHtml; }
                alert(data.message || 'An error occurred.');
            }
        })
        .catch(err => {
            console.error(err);
            if (cardBtn) { cardBtn.disabled = false; cardBtn.innerHTML = originalCardHtml; }
            if (floatingBtn) { floatingBtn.disabled = false; floatingBtn.innerHTML = originalFloatingHtml; }
            alert('Something went wrong.');
        });
    @endguest
}

function clearCartAndAddItems(btn, mappingIds, packageMappingIds) {
    fetch("{{ route('cart.clear') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            submitLabToCart(btn, mappingIds, packageMappingIds);
        } else {
            alert('Failed to clear cart.');
        }
    });
}
</script>
@endsection

