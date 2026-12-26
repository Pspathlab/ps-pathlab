@extends('patient.layouts.app')
@section('title', 'Tests by Labs')

@section('content')
<script>
document.addEventListener("DOMContentLoaded", function () {

    let savedCity = localStorage.getItem("selectedCity");

    // Only run on tests main page (not lab detail page)
    if (savedCity && window.location.pathname === "/lab-tests") {
        let url = new URL(window.location.href);
        // If URL does not already have ?city=...
        if (!url.searchParams.get("city")) {
            url.searchParams.set("city", savedCity);
            window.location.href = url.toString();  // redirect ONCE with city
        }
    }

});

//serch test part

document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".search-tab");
    const testBox = document.getElementById("testSearchBox");
    const labBox = document.getElementById("labSearchBox");

    tabs.forEach(tab => {
        tab.addEventListener("click", () => {

            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            let type = tab.dataset.type;

            if (type === "test") {
                testBox.classList.remove("d-none");
                labBox.classList.add("d-none");
            }

            if (type === "lab") {
                labBox.classList.remove("d-none");
                testBox.classList.add("d-none");

                loadLabSuggestions();
            }

        });
    });

});
</script>

</script>
<style>
 .search-type-box {
    padding: 15px;
    border-radius: 15px;
    gap: 10px;
}

.search-tab {
    flex: 1;
    text-align: center;
    padding: 15px 10px;
    border-radius: 15px;
    border: 2px solid #c5cdd8;
    background: #eef2f8;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-tab:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    border-color: #0076ce;
}

.search-tab.active {
    background: #0076ce;
    color: #fff;
    border-color: #0076ce;
    transform: translateY(-4px);
    box-shadow: 0 6px 15px rgba(11, 117, 184, 0.3);
}

.search-tab img.tab-icon {
    width: 28px;
    display: block;
    margin: 0 auto 8px;
}
.search-tab .tab-icon {
    font-size: 26px;
    display: block;
    margin: 0 auto 8px;
}

.highlight {
    background-color: #fff3cd;
    color: #d63384;
    font-weight: 600;
    padding: 0 3px;
    border-radius: 4px;
}

.filter-sidebar {
    position: sticky;
    top: 100px;
    border-radius: 12px;
}

.filter-group h6 {
    font-size: 14px;
    margin-bottom: 12px;
}

.filter-options::-webkit-scrollbar {
    width: 6px;
}

.filter-options::-webkit-scrollbar-thumb {
    background-color: #ced4da;
    border-radius: 10px;
}

.pkg-card {
    transition: all 0.3s ease;
}

.pkg-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
}

/* Collapsible Filter Sidebar Styling */
.filter-header {
    cursor: pointer;
    user-select: none;
    transition: all 0.2s ease;
}
.filter-header:hover h6 {
    color: #0076ce !important;
}
.filter-chevron {
    font-size: 11px;
    transition: transform 0.25s ease;
    color: #64748b;
}
.filter-header[aria-expanded="false"] .filter-chevron {
    transform: rotate(-90deg);
}
.filter-header[aria-expanded="true"] .filter-chevron {
    transform: rotate(0deg);
}
</style>

<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="my-3">All Lab 
            <span class="text-primary fw-bold"> Tests</span>
            
        </h2>
    </div>
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <div class="container my-4">

                    <div class="search-type-box d-flex justify-content-between">
                        <div class="search-tab active" data-type="test">
                            <i class="fa fa-flask tab-icon"></i>
                            
                            <span>Search by Test</span>
                        </div>

                        <div class="search-tab" data-type="lab">
                             <i class="fa fa-hospital tab-icon"></i>
                            <span>Search by Lab</span>
                        </div>
                    </div>

                    <!-- Test Search Input -->
                    <div id="testSearchBox" class="mt-3">
                        <input type="text" id="testSearchInput"
                               class="form-control form-control-lg shadow-sm"
                               placeholder="Search Tests">

                        <div id="searchResultsBox" 
                             class="list-group shadow-sm mt-1 d-none"
                             style="max-height: 250px; overflow-y: auto;">
                        </div>

                        <div id="selectedItems" class="mt-3"></div>

                        <button id="continueBtn" class="btn btn-primary w-100 mt-3">Continue</button>
                    </div>


                    <!-- Lab Search Input -->
                    <!-- <div id="labSearchBox" class="mt-3 d-none">
                        <input type="text" 
                               class="form-control form-control-lg shadow-sm"
                               placeholder="Search Labs">
                        <button class="btn btn-primary w-100 mt-3">Continue</button>
                    </div> -->

                    <div id="labSearchBox" class="mt-3 d-none">
                        <input type="text" id="labSearchInput"
                               class="form-control form-control-lg shadow-sm"
                               placeholder="Search Labs">

                        <div id="labResultsBox"
                             class="list-group shadow-sm mt-1 d-none"
                             style="max-height: 250px; overflow-y: auto;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
    <div class="row">
        <!-- Sidebar Column -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="card shadow-sm border-0 filter-sidebar" style="position: sticky; top: 100px;">
                <div class="card-body">
                    <form id="filterForm" action="{{ route('tests.index') }}" method="GET">
                        <input type="hidden" name="city" id="cityInput" value="{{ request('city') }}">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-filter me-2 text-primary"></i>Filters</h5>
                            <a href="{{ route('tests.index') }}" class="text-muted small text-decoration-none">Clear all</a>
                        </div>
                        <hr class="my-2">
                        
                        <!-- Sort & Show Filter Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#sortShowCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Sort &amp; Display</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="sortShowCollapse">
                                <div class="mb-2">
                                    <label class="form-label small text-muted mb-1">Sort By</label>
                                    <select name="sort" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit()">
                                        <option value="">Default</option>
                                        <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>Popularity</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    </select>
                                </div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="popular" value="1" id="filterPopular" {{ request('popular') ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                    <label class="form-check-label text-muted small" for="filterPopular">
                                        Most Popular only
                                    </label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Health Concerns Filter Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#healthConcernCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Health Concerns</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="healthConcernCollapse">
                                <div class="mb-2 position-relative">
                                    <input type="text" id="healthConcernSearch" class="form-control form-control-sm pe-4 shadow-none" placeholder="Search concern..." onkeyup="filterHealthConcerns()">
                                    <i class="fa fa-search position-absolute text-muted" style="right: 10px; top: 50%; transform: translateY(-50%); font-size: 0.8rem;"></i>
                                </div>

                                <div class="filter-options" id="healthConcernList" style="max-height: 180px; overflow-y: auto;">
                                    @php
                                        $pathologyConcerns = (isset($healthConcerns) && $healthConcerns->count() > 0)
                                            ? $healthConcerns->filter(function($c) {
                                                return empty($c->category) || strcasecmp($c->category, 'Pathology') === 0;
                                            })
                                            : collect();
                                    @endphp
                                    @if($pathologyConcerns->isNotEmpty())
                                        @foreach($pathologyConcerns as $concern)
                                        <div class="form-check mb-1 health-concern-item" data-name="{{ strtolower($concern->name) }}" data-category="{{ strtolower($concern->category ?? '') }}">
                                            <input class="form-check-input" type="checkbox" name="health_concern[]" value="{{ $concern->id }}" id="concern-{{ $concern->id }}" {{ in_array($concern->id, (array)request('health_concern', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                            <label class="form-check-label text-muted small" for="concern-{{ $concern->id }}">
                                                {{ $concern->name }}
                                            </label>
                                        </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted small mb-0">No health concerns available</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Sample Type Filter Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#sampleTypeCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Sample Type</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="sampleTypeCollapse">
                                <div class="filter-options" style="max-height: 180px; overflow-y: auto;">
                                    @foreach($sampleTypes as $sample)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="sample_type[]" value="{{ $sample }}" id="sample-{{ Str::slug($sample) }}" {{ in_array($sample, (array)request('sample_type', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                        <label class="form-check-label text-muted small" for="sample-{{ Str::slug($sample) }}">{{ $sample }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Report Time Filter Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#reportTimeCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Report Time</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="reportTimeCollapse">
                                <div class="filter-options" style="max-height: 180px; overflow-y: auto;">
                                    @foreach($reportTimes as $time)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="report_time[]" value="{{ $time }}" id="time-{{ Str::slug($time) }}" {{ in_array($time, (array)request('report_time', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                        <label class="form-check-label text-muted small" for="time-{{ Str::slug($time) }}">{{ $time }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Categories Filter Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#categoriesCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Categories</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="categoriesCollapse">
                                <div class="accordion accordion-flush" id="categoryAccordion">
                                    @foreach($departments as $dept)
                                    <div class="accordion-item bg-transparent border-0 mb-1">
                                        <h2 class="accordion-header" id="heading-{{ $dept->id }}">
                                            <button class="accordion-button collapsed py-2 bg-transparent text-dark fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $dept->id }}" style="box-shadow: none;">
                                                <div class="form-check d-flex align-items-center flex-grow-1 m-0 p-0 ps-4" onclick="event.stopPropagation();">
                                                    <input class="form-check-input me-2" type="checkbox" name="department[]" value="{{ $dept->id }}" id="dept-{{ $dept->id }}" {{ in_array($dept->id, (array)request('department', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                                    <label class="form-check-label" for="dept-{{ $dept->id }}">{{ $dept->name }}</label>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $dept->id }}" class="accordion-collapse collapse {{ in_array($dept->id, (array)request('department', [])) || array_intersect($dept->subDepartments->pluck('id')->toArray(), (array)request('sub_department', [])) ? 'show' : '' }}">
                                            <div class="accordion-body py-1 ps-4 pe-0">
                                                @foreach($dept->subDepartments as $sub)
                                                <div class="form-check mb-1 ps-4">
                                                    <input class="form-check-input" type="checkbox" name="sub_department[]" value="{{ $sub->id }}" id="sub-{{ $sub->id }}" {{ in_array($sub->id, (array)request('sub_department', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                                    <label class="form-check-label text-muted small" for="sub-{{ $sub->id }}">{{ $sub->name }}</label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Column -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Showing {{ $tests->total() }} Tests</h5>
            </div>

            <div class="row g-4">
                @foreach($tests as $test)
                    @php
                        $activeMappings = $test->labTestMappings;
                        $labCount = $activeMappings->count();
                        $lowestPriceMapping = $activeMappings->sortBy('offer_price')->first();
                        $minPrice = $lowestPriceMapping ? $lowestPriceMapping->offer_price : 0;
                        $mrpPrice = $lowestPriceMapping ? $lowestPriceMapping->mrp_price : 0;
                    @endphp

                    <div class="col-xl-6 col-lg-6 col-md-12 d-flex">
                        <div class="card pkg-card text-start shadow-sm border-1 w-100 d-flex flex-column" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                            <div class="card-header bg-white border-0 pb-0 pt-3">
                                <h5 class="fw-bold mb-2" style="font-size: 16px; line-height: 1.4;">
                                    <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none fw-bold" style="color: #0076ce !important;">
                                        {{ strtoupper($test->test_name) }}
                                    </a>
                                </h5>
                                @if($test->healthConcerns && $test->healthConcerns->count() > 0)
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        @foreach($test->healthConcerns as $hc)
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size: 11px; font-weight: 500;">
                                                <i class="fa fa-tag me-1"></i>{{ $hc->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                <hr class="mt-0 mb-3" style="border-top: 1px dashed #e2e8f0;">
                            </div>

                            <div class="card-body d-flex flex-column flex-grow-1 pt-0">
                                <div class="d-flex justify-content-between mb-3 text-muted" style="font-size: 13px;">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: #f0f7fc; border-radius: 6px; color: #0076ce;">
                                            <i class="fa fa-flask" style="font-size: 13px;"></i>
                                        </div>
                                        <div>
                                            <span class="d-block text-muted" style="font-size: 11px;">Parameters</span>
                                            <strong class="text-dark">{{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }}</strong>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: #f0f7fc; border-radius: 6px; color: #0076ce;">
                                            <i class="fa-regular fa-clock" style="font-size: 13px;"></i>
                                        </div>
                                        <div>
                                            <span class="d-block text-muted" style="font-size: 11px;">Report in</span>
                                            <strong class="text-dark">{{ $lowestPriceMapping && $lowestPriceMapping->reporting_time ? strtoupper($lowestPriceMapping->reporting_time) : 'SAME DAY' }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="my-2" style="border-top: 1px dashed #e2e8f0;"></div>

                                <div class="d-flex justify-content-between align-items-center my-2">
                                    <div>
                                        <span class="d-block text-muted" style="font-size: 11px;">Available At</span>
                                        <strong class="text-dark" style="font-size: 13px;">{{ $lowestPriceMapping && $lowestPriceMapping->lab ? $lowestPriceMapping->lab->name : 'N/A' }}</strong>
                                        @if($labCount > 1)
                                            <span class="fw-semibold text-primary" style="font-size: 11px;">+{{ $labCount - 1 }} more</span>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block text-decoration-line-through" style="font-size: 12px;">
                                            @if($mrpPrice > $minPrice)
                                                ₹ {{ number_format($mrpPrice) }}
                                            @endif
                                        </small>
                                        <span class="fw-bold fs-5" style="color: #0076ce;">
                                            ₹ {{ number_format($minPrice) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="button" 
                                            class="btn btn-outline-primary w-100 card-action-btn fw-semibold py-2" 
                                            data-selection-id="{{ $test->id }}" 
                                            data-selection-type="test" 
                                            data-default-text="+ Book Now" 
                                            onclick="toggleItemSelection({{ $test->id }}, '{{ addslashes($test->test_name) }}', 'test')">
                                        + Book Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $tests->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

            @if($tests->isEmpty())
                <div class="text-center py-5">
                    <i class="fa fa-flask fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No tests found matching your filters.</h5>
                    <a href="{{ route('tests.index') }}" class="btn btn-primary mt-3">Clear Filters</a>
                </div>
            @endif
        </div>
    </div>


</div>
       <!------slider popup form----------------->
<div class="modal fade" id="sliderFormModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="sliderFormModalTitle">Enquiry</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="{{ route('slider.enquiry') }}">
        @csrf
        <input type="hidden" name="slider_id" id="sliderFormId">

        <div class="modal-body">

          <div class="mb-3" id="field_name" style="display:none;">
            <input type="text" name="name" class="form-control" placeholder="Name" required >
          </div>

          <div class="mb-3" id="field_email" style="display:none;">
            <input type="email" name="email" class="form-control" placeholder="Email" >
          </div>

          <div class="mb-3" id="field_phone" style="display:none;">
            <input type="text" name="phone" class="form-control" placeholder="Phone" required >
          </div>

          <div class="mb-3" id="field_message" style="display:none;">
            <textarea name="message" class="form-control" placeholder="Message"></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Submit</button>
        </div>

      </form>

    </div>
  </div>
</div>
<script>
    // =====================
    // SLIDER POPUP LOGIC
    // =====================
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".slider-popup-trigger").forEach(img => {
        img.addEventListener("click", function () {

            if (this.dataset.form != "1") {
                return; // No form -> no popup
            }

            // Load modal data
            document.getElementById("sliderFormId").value = this.dataset.id;
            document.getElementById("sliderFormModalTitle").innerText = this.dataset.title;

            // Show/hide fields
            document.getElementById("field_name").style.display = this.dataset.name == "1" ? "block" : "none";
            document.getElementById("field_email").style.display = this.dataset.email == "1" ? "block" : "none";
            document.getElementById("field_phone").style.display = this.dataset.phone == "1" ? "block" : "none";
            document.getElementById("field_message").style.display = this.dataset.message == "1" ? "block" : "none";

            // Open modal
            new bootstrap.Modal(document.getElementById("sliderFormModal")).show();
        });
    });

});

let selectedItems = [];

document.getElementById("testSearchInput").addEventListener("keyup", function () {

    let keyword = this.value.trim();
    let city = localStorage.getItem("selectedCity");

    if (keyword.length < 2) {
        document.getElementById("searchResultsBox").classList.add("d-none");
        return;
    }

    fetch(`/search-tests?keyword=${keyword}&city=${city}`)
        .then(res => res.json())
        .then(data => {
            let box = document.getElementById("searchResultsBox");
            box.innerHTML = "";

            if (data.length === 0) {
                box.classList.add("d-none");
                return;
            }

            data.forEach(item => {
                let el = document.createElement("a");
                el.classList.add("list-group-item", "list-group-item-action");
                el.innerHTML = `
    <div>
        <div class="fw-bold">
            ${highlightText(item.name, keyword)}
        </div>

        ${
            item.also_known_as
                ? `<div class="small text-muted mt-1">
                        <small>Also Known As:</small>
                        ${highlightText(item.also_known_as, keyword)}
                   </div>`
                : ''
        }
    </div>
`;




                el.dataset.id = item.id;

                el.onclick = function () {
                    addSelectedItem(this.dataset.id, this.innerText);
                };

                box.appendChild(el);
            });

            box.classList.remove("d-none");
        });
});

function addSelectedItem(id, name) {
    if (typeof toggleItemSelection === 'function') {
        const items = getSelectedItems();
        if (!items.some(item => item.id.toString() === id.toString() && item.type === 'test')) {
            toggleItemSelection(id, name, 'test');
        }
    }

    document.getElementById("testSearchInput").value = "";
    document.getElementById("searchResultsBox").innerHTML = "";
    document.getElementById("searchResultsBox").classList.add("d-none");
}

document.getElementById("continueBtn").addEventListener("click", function () {
    if (typeof redirectToChooseLab === 'function') {
        redirectToChooseLab();
    }
});

document.getElementById("labSearchInput")?.addEventListener("keyup", function () {

    let keyword = this.value.trim();
    let city = localStorage.getItem("selectedCity");

    if (keyword.length < 2) {
        document.getElementById("labResultsBox").classList.add("d-none");
        return;
    }

    fetch(`/search-labs?keyword=${keyword}&city=${city}`)
        .then(res => res.json())
        .then(data => {

            let box = document.getElementById("labResultsBox");
            box.innerHTML = "";

            if (data.length === 0) {
                box.classList.add("d-none");
                return;
            }

            data.forEach(lab => {
                let el = document.createElement("a");
                el.classList.add("list-group-item", "list-group-item-action");
                el.innerText = lab.name;

                el.onclick = function () {
                    window.location.href = `/lab/${lab.url}`;
                };

                box.appendChild(el);
            });

            box.classList.remove("d-none");
        });
});


function loadLabSuggestions() {

    let city = localStorage.getItem("selectedCity");
    let box = document.getElementById("labResultsBox");

    if (!city) return;

    fetch(`/search-labs?city=${city}`)
        .then(res => res.json())
        .then(data => {

            box.innerHTML = "";

            if (data.length === 0) {
                box.classList.add("d-none");
                return;
            }

            data.forEach(lab => {
                let el = document.createElement("a");
                el.classList.add("list-group-item", "list-group-item-action");
                el.innerText = lab.name;

                el.onclick = function () {
                    window.location.href = `/lab/${lab.url}`;
                };

                box.appendChild(el);
            });

            box.classList.remove("d-none");
        });
}

function highlightText(text, keyword) {
    if (!keyword) return text;

    const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); // escape regex
    const regex = new RegExp(`(${escaped})`, 'gi');

    return text.replace(regex, '<span class="highlight">$1</span>');
}

function filterHealthConcerns() {
    let input = document.getElementById("healthConcernSearch").value.toLowerCase();
    let items = document.querySelectorAll(".health-concern-item");

    items.forEach(function(item) {
        let name = item.getAttribute("data-name");
        if (name.includes(input)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const q = urlParams.get('q') || urlParams.get('category_slug');
    if (q) {
        const input = document.getElementById("testSearchInput");
        if (input) {
            input.value = q;
            // Dispatch a keyup event to trigger search suggestions
            input.dispatchEvent(new KeyboardEvent('keyup', { key: 'a' }));
        }
    }
});

</script>
@endsection
