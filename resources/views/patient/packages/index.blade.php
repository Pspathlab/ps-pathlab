@extends('patient.layouts.app')
@section('title', 'All Packages')

@section('content')

<style>
.pkg-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    border-radius: 14px !important;
}
.pkg-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.pkg-card .card-header h5 {
    min-height: 48px;
    max-height: 48px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.pkg-card .card-footer {
    margin-top: auto !important;
    width: 100% !important;
}
.pkg-card .price-section {
    min-height: 38px;
}

/* Category Filter Tabs with Header Primary Color */
.package-category-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-bottom: 35px;
}
.package-cat-pill {
    background: #ffffff;
    color: #475569;
    border: 1.5px solid #e2e8f0;
    padding: 8px 22px;
    border-radius: 50px;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none !important;
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
}
.package-cat-pill:hover {
    border-color: #0076ce;
    color: #0076ce !important;
    background: #f0f7ff;
    transform: translateY(-1px);
}
.package-cat-pill.active {
    background: #0076ce !important;
    color: #ffffff !important;
    border-color: #0076ce !important;
    box-shadow: 0 4px 14px rgba(0, 118, 206, 0.3) !important;
}
.package-cat-pill.active i {
    color: #ffffff !important;
}
.package-cat-pill i {
    color: #0076ce;
    font-size: 14px;
}
.btn-toggle-cat-pills {
    background: #f0f7ff !important;
    border: 1.5px dashed #0076ce !important;
    color: #0076ce !important;
    font-weight: 700 !important;
    cursor: pointer;
    user-select: none;
}
.btn-toggle-cat-pills:hover {
    background: #0076ce !important;
    border-color: #0076ce !important;
    border-style: solid !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(0, 118, 206, 0.3) !important;
    transform: translateY(-1px);
}
.btn-toggle-cat-pills:hover i {
    color: #ffffff !important;
}

/* Collapsible Filter Sidebar Styling */
.filter-sidebar {
    position: sticky;
    top: 100px;
    border-radius: 12px;
}
.filter-group h6 {
    font-size: 14px;
    margin-bottom: 0;
}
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
.filter-options::-webkit-scrollbar {
    width: 6px;
}
.filter-options::-webkit-scrollbar-thumb {
    background-color: #ced4da;
    border-radius: 10px;
}

/* Mobile view adjustments */
@media (max-width: 767px) {
    .desktop-title { display: none !important; }
    
    .mobile-banner {
        background-color: #0076ce;
        background: linear-gradient(135deg, #0076ce 0%, #00569e 100%);
        color: white;
        padding: 30px 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .mobile-banner h3 {
        position: relative;
        z-index: 2;
        font-weight: 700;
        margin-bottom: 8px;
        font-size: 24px;
    }
    .mobile-banner p {
        position: relative;
        z-index: 2;
        font-size: 14px;
        margin-bottom: 0;
        opacity: 0.9;
    }

    .mobile-filter-btn {
        background-color: #0076ce;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 15px;
    }
    
    /* Filter Sidebar Mobile */
    .filter-wrapper {
        position: fixed;
        top: 0;
        left: -100%;
        width: 85%;
        max-width: 320px;
        height: 100vh;
        z-index: 1050;
        background: #fff;
        transition: 0.3s ease-in-out;
        overflow-y: auto;
    }
    .filter-wrapper.show {
        left: 0;
    }
    .filter-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0,0,0,0.5);
        z-index: 1040;
        display: none;
    }
    .filter-overlay.show {
        display: block;
    }
    .filter-sidebar {
        position: static !important;
        box-shadow: none !important;
        padding-top: 0 !important;
    }
    .mobile-filter-header {
        display: flex !important;
        padding: 15px 20px;
        background: #f8f9fa;
        border-bottom: 1px solid #e2e8f0;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .desktop-filter-header {
        display: none !important;
    }

    /* Package Pills Mobile Stack */
    .package-category-tabs {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }
    .package-cat-pill {
        justify-content: center;
    }
    .package-cat-pill.mobile-extra-pill {
        display: none !important;
    }
    .package-category-tabs.expanded .package-cat-pill.mobile-extra-pill {
        display: inline-flex !important;
    }
}
.mobile-filter-header {
    display: none;
}
</style>

<div class="container py-4">
    <!-- Desktop Title -->
    <div class="desktop-title text-center">
        <h2 class="mb-4 fw-bold" style="color: #002d51;">
            All Health <span class="text-primary fw-bold" style="color: #0076ce !important;">Checkup Packages</span>
            <span class="heartbeat-line"></span>
        </h2>
    </div>

    <!-- Mobile Banner -->
    <div class="d-md-none mobile-banner">
        <h3>All Health Checkup Packages</h3>
        <p>Comprehensive health packages to monitor and maintain your well-being.</p>
    </div>

    <!-- Mobile Filter Button -->
    <div class="d-md-none mb-3">
        <button class="mobile-filter-btn w-100" type="button" onclick="toggleMobileFilters()">
            <i class="fa fa-filter"></i> Filters
        </button>
    </div>

    <!-- PILL CATEGORY FILTERS -->
    <div class="package-category-tabs" id="packageCategoryTabs">
        <a href="{{ route('packages.index') }}" class="package-cat-pill {{ empty(request('category')) ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i> All Packages
        </a>
        @foreach($categories as $index => $cat)
            @php
                $isActive = in_array($cat->id, (array)request('category', []));
                $isExtra = $index >= 7; // Desktop logic
                $isMobileExtra = $index >= 3; // Mobile logic
            @endphp
            <a href="{{ route('packages.index', ['category' => [$cat->id]]) }}" 
               class="package-cat-pill {{ $isActive ? 'active' : '' }} {{ $isExtra ? 'extra-category-pill' : '' }} {{ $isMobileExtra ? 'mobile-extra-pill' : '' }}"
               style="{{ $isExtra ? 'display: none;' : '' }}"
               data-is-active="{{ $isActive ? '1' : '0' }}">
                <i class="fa-solid fa-square-plus"></i> {{ $cat->category_name }}
            </a>
        @endforeach

        @if($categories->count() > 3)
            <button type="button" 
                    class="package-cat-pill btn-toggle-cat-pills {{ $categories->count() <= 7 ? 'd-md-none' : '' }}" 
                    id="toggleMoreCategories" 
                    onclick="togglePackageCategories()"
                    aria-expanded="false">
                <i class="fa-solid fa-chevron-down" id="toggleCatIcon"></i>
                <span id="toggleCatText">
                    <span class="d-none d-md-inline">+{{ max(0, $categories->count() - 7) }} More Packages</span>
                    <span class="d-inline d-md-none">+{{ max(0, $categories->count() - 3) }} More Packages</span>
                </span>
            </button>
        @endif
    </div>

    <div class="row g-4">
        <!-- Filter Overlay for mobile -->
        <div class="filter-overlay" onclick="toggleMobileFilters()"></div>

        <!-- LEFT SIDEBAR: FILTERS -->
        <div class="col-lg-3 col-md-4 filter-wrapper">
            <div class="mobile-filter-header">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-filter me-2 text-primary"></i>Filters</h5>
                <button type="button" class="btn-close" onclick="toggleMobileFilters()"></button>
            </div>
            <div class="card shadow-sm border-0 filter-sidebar" style="position: sticky; top: 100px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 desktop-filter-header">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-filter me-2 text-primary"></i>Filters</h5>
                        <a href="{{ route('packages.index') }}" class="text-muted small text-decoration-none">Clear all</a>
                    </div>
                    <hr class="my-2 desktop-filter-header">

                    <form id="filterForm" method="GET" action="{{ route('packages.index') }}">
                        
                        <!-- Search Package Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#pkgSearchCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Search Package</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="pkgSearchCollapse">
                                <div class="position-relative">
                                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm pe-4 shadow-none" placeholder="Search package..." onkeydown="if(event.key === 'Enter'){ document.getElementById('filterForm').submit(); }">
                                    <i class="fa fa-search position-absolute text-muted" style="right: 10px; top: 50%; transform: translateY(-50%); font-size: 0.8rem; cursor: pointer;" onclick="document.getElementById('filterForm').submit()"></i>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Sorting Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#pkgSortCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Sort By</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="pkgSortCollapse">
                                <select name="sort" class="form-select form-select-sm shadow-none" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Default</option>
                                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                    <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </div>
                        </div>
                        <hr class="my-2">

                        <!-- Package Categories Group -->
                        <div class="filter-group mb-3">
                            <div class="filter-header d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#pkgCategoryCollapse" aria-expanded="true">
                                <h6 class="fw-bold text-dark mb-0">Package Categories</h6>
                                <i class="fa-solid fa-chevron-down filter-chevron"></i>
                            </div>
                            <div class="collapse show mt-2" id="pkgCategoryCollapse">
                                <div class="mb-2 position-relative">
                                    <input type="text" id="pkgCatSearchInput" class="form-control form-control-sm pe-4 shadow-none" placeholder="Search category..." onkeyup="filterPackageCategoriesList()">
                                    <i class="fa fa-search position-absolute text-muted" style="right: 10px; top: 50%; transform: translateY(-50%); font-size: 0.8rem;"></i>
                                </div>
                                <div class="filter-options" id="pkgCategoryList" style="max-height: 220px; overflow-y: auto;">
                                    @foreach($categories as $cat)
                                    <div class="form-check mb-1 pkg-cat-item" data-name="{{ strtolower($cat->category_name) }}">
                                        <input class="form-check-input" type="checkbox" name="category[]" value="{{ $cat->id }}" id="pkg-cat-{{ $cat->id }}" {{ in_array($cat->id, (array)request('category', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                        <label class="form-check-label text-muted small" for="pkg-cat-{{ $cat->id }}">
                                            {{ $cat->category_name }}
                                        </label>
                                    </div>
                                    @if($cat->packageSubcategories && $cat->packageSubcategories->count() > 0)
                                        <div class="ps-3 mb-1">
                                            @foreach($cat->packageSubcategories as $sub)
                                            <div class="form-check mb-1 pkg-cat-item" data-name="{{ strtolower($sub->name) }}">
                                                <input class="form-check-input" type="checkbox" name="subcategory[]" value="{{ $sub->id }}" id="pkg-sub-{{ $sub->id }}" {{ in_array($sub->id, (array)request('subcategory', [])) ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit()">
                                                <label class="form-check-label text-muted small" for="pkg-sub-{{ $sub->id }}">
                                                    {{ $sub->name }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT: PACKAGES GRID -->
        <div class="col-lg-9 col-md-8">
            @if($packages->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No packages found matching your criteria.</h5>
                    <a href="{{ route('packages.index') }}" class="btn btn-outline-primary mt-3">Clear Filters</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($packages as $package)
                        @php
                            $labLogo = $package->image;
                        @endphp
    
                        <div class="col-lg-6 col-md-6 col-12 package-item d-flex">
                            <div class="card pkg-card text-start shadow-sm border-1 h-100 w-100 d-flex flex-column justify-content-between">

                                <div>
                                    <div class="card-header bg-white border-0 pb-0 pt-3">
                                        <h5 class="fw-bold text-dark mb-2" style="font-size: 1.1rem; line-height: 1.4;">{{ $package->package_name }}</h5>
                                        <hr class="mt-0 mb-3">
                                    </div>

                                    @if($labLogo)
                                        <img src="{{ asset('storage/' . $labLogo) }}" class="card-img-top px-3 object-fit-contain" style="height: 140px;" alt="Lab">
                                    @endif

                                    <div class="card-body pb-0">
                                        <div class="d-flex justify-content-between align-items-center mb-3 fw-bold small text-muted">
                                            <span><i class="fa-solid fa-flask text-primary me-1"></i> {{ max($package->total_parameter, 1) }} Parameters</span>
                                            <span><i class="fa-regular fa-clock text-primary me-1"></i> {{ format_reporting_time($package->reporting_time, '24 Hrs') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer bg-white border-0 pt-0 pb-3 px-3 mt-auto">
                                    <div class="pt-3 border-top">
                                        <div class="d-flex justify-content-between align-items-center price-section mb-3">
                                            <div>
                                                @if($package->mrp_price > $package->offer_price)
                                                    <small class="text-muted d-block text-decoration-line-through" style="font-size: 0.8rem;">
                                                        ₹{{ number_format($package->mrp_price) }}
                                                    </small>
                                                @endif
                                                <span class="fw-bold text-success fs-5">₹{{ number_format($package->offer_price) }}</span>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2 w-100">
                                            <a class="btn btn-outline-primary flex-grow-1 fw-semibold"
                                               href="{{ route('package.details', $package->id) }}">
                                                Details
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-primary flex-grow-1 fw-semibold card-action-btn" 
                                                    data-selection-id="{{ $package->id }}" 
                                                    data-selection-type="package" 
                                                    data-btn-style="primary" 
                                                    data-default-text="<i class='fa-solid fa-cart-shopping me-1'></i> Add to Cart" 
                                                    onclick="toggleItemSelection({{ $package->id }}, '{{ addslashes($package->package_name) }}', 'package', {{ $package->offer_price ?? $package->price ?? 0 }})">
                                                <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-5">
                    {{ $packages->appends(request()->query())->links('pagination::bootstrap-5') }}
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
function toggleMobileFilters() {
    document.querySelector('.filter-wrapper').classList.toggle('show');
    document.querySelector('.filter-overlay').classList.toggle('show');
}

function togglePackageCategories() {
    const isMobile = window.innerWidth <= 767;
    const container = document.getElementById('packageCategoryTabs');
    const extraPills = document.querySelectorAll('.extra-category-pill');
    const toggleBtn = document.getElementById('toggleMoreCategories');
    const toggleText = document.getElementById('toggleCatText');
    const toggleIcon = document.getElementById('toggleCatIcon');
    const totalExtra = {{ max(0, $categories->count() - 7) }};
    const totalMobileExtra = {{ max(0, $categories->count() - 3) }};

    if (isMobile) {
        container.classList.toggle('expanded');
        let isExpanded = container.classList.contains('expanded');
        
        if (isExpanded) {
            if (toggleText) toggleText.innerHTML = 'View Less';
            if (toggleIcon) {
                toggleIcon.classList.remove('fa-chevron-down');
                toggleIcon.classList.add('fa-chevron-up');
            }
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        } else {
            if (toggleText) toggleText.innerHTML = '<span class="d-none d-md-inline">+' + totalExtra + ' More Packages</span><span class="d-inline d-md-none">+' + totalMobileExtra + ' More Packages</span>';
            if (toggleIcon) {
                toggleIcon.classList.remove('fa-chevron-up');
                toggleIcon.classList.add('fa-chevron-down');
            }
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }
        return;
    }

    if (!extraPills.length) return;

    const isHidden = extraPills[0].style.display === 'none' || extraPills[0].style.display === '';

    if (isHidden) {
        extraPills.forEach(pill => {
            pill.style.display = 'inline-flex';
        });
        if (toggleText) toggleText.innerHTML = 'View Less';
        if (toggleIcon) {
            toggleIcon.classList.remove('fa-chevron-down');
            toggleIcon.classList.add('fa-chevron-up');
        }
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    } else {
        extraPills.forEach(pill => {
            pill.style.display = 'none';
        });
        if (toggleText) toggleText.innerHTML = '<span class="d-none d-md-inline">+' + totalExtra + ' More Packages</span><span class="d-inline d-md-none">+' + totalMobileExtra + ' More Packages</span>';
        if (toggleIcon) {
            toggleIcon.classList.remove('fa-chevron-up');
            toggleIcon.classList.add('fa-chevron-down');
        }
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    }
}

document.addEventListener("DOMContentLoaded", function () {
    // If an active category pill is in the hidden extra group, expand automatically
    const activeExtraDesktop = document.querySelector('.extra-category-pill[data-is-active="1"]');
    const activeExtraMobile = document.querySelector('.mobile-extra-pill[data-is-active="1"]');
    
    if (window.innerWidth <= 767 && activeExtraMobile) {
        togglePackageCategories();
    } else if (window.innerWidth > 767 && activeExtraDesktop) {
        togglePackageCategories();
    }

    // Slider Popup Logic
    document.querySelectorAll(".slider-popup-trigger").forEach(img => {
        img.addEventListener("click", function () {
            if (this.dataset.form != "1") {
                return;
            }
            document.getElementById("sliderFormId").value = this.dataset.id;
            document.getElementById("sliderFormModalTitle").innerText = this.dataset.title;
            document.getElementById("field_name").style.display = this.dataset.name == "1" ? "block" : "none";
            document.getElementById("field_email").style.display = this.dataset.email == "1" ? "block" : "none";
            document.getElementById("field_phone").style.display = this.dataset.phone == "1" ? "block" : "none";
            document.getElementById("field_message").style.display = this.dataset.message == "1" ? "block" : "none";
            new bootstrap.Modal(document.getElementById("sliderFormModal")).show();
        });
    });

    const urlParams = new URLSearchParams(window.location.search);
    const q = urlParams.get('q');
    if (q) {
        const input = document.querySelector('input[name="q"]');
        if (input) input.value = q;
    }
});
function filterPackageCategoriesList() {
    let input = document.getElementById("pkgCatSearchInput").value.toLowerCase();
    let items = document.querySelectorAll(".pkg-cat-item");

    items.forEach(function(item) {
        let name = (item.getAttribute("data-name") || "").toLowerCase();
        if (name.includes(input)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }
    });
}
</script>

@endsection
