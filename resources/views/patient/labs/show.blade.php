@extends('patient.layouts.app')
@section('title', $lab->name)

@section('content')
  <style>
    body {
      background-color: #f8fafc;
    }

    /* Main card styling */
    .lab-card {
      border-radius: 1.1rem;
      border-left: 5px solid #0076ce;
      background: #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }

    .badge-open {
      background-color: rgba(25, 135, 84, 0.12);
      color: #198754;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .chip {
      display: inline-block;
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
      background-color: #f1f5f9;
      font-size: 0.8rem;
      margin: 0.15rem 0.25rem 0.15rem 0;
    }

    .nav-lab-tabs {
      border-radius: 12px 12px 0 0;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
    }

    .nav-lab-tabs .nav-link {
      border-radius: 0;
      color: #475569;
      font-weight: 600;
      font-size: 1rem;
      padding: 14px 20px;
      white-space: nowrap;
      transition: all 0.2s ease;
    }

    .nav-lab-tabs .nav-link.active {
      color: #0076ce !important;
      border-bottom: 3px solid #0076ce;
      background-color: #fff;
    }

    .tab-pane {
      font-size: 0.98rem;
      line-height: 1.65;
    }

    .gallery-img {
      border-radius: 0.75rem;
      object-fit: cover;
      height: 220px;
      width: 100%;
      cursor: pointer;
    }

    .gallery-card {
      position: relative;
      overflow: hidden;
      border-radius: 0.85rem;
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .lab-logo-img {
      max-height: 90px;
      max-width: 180px;
      object-fit: contain;
      background: #fff;
      padding: 6px 10px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0,0,0,.08);
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .lab-logo-img:hover {
      transform: scale(1.04);
      box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }

    .gallery-card:hover {
      transform: scale(1.02);
      box-shadow: 0 10px 24px rgba(0,0,0,.12);
    }

    .card .badge {
      font-size: 0.82rem;
      padding: 0.35rem 0.55rem;
      border-radius: 8px;
    }

    .trust-card {
      display: flex;
      gap: 16px;
      background: #ffffff;
      border-left: 5px solid #0076ce;
      border-radius: 14px;
      padding: 18px 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,.05);
    }

    .trust-icon {
      min-width: 44px;
      height: 44px;
      background: rgba(0, 118, 206, 0.1);
      color: #0076ce;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      font-size: 1.3rem;
    }

    .trust-content p {
      font-size: 0.95rem;
      line-height: 1.6;
      color: #475569;
    }

    /* Green Add to Cart and Book button */
    .btn-add-cart-green {
      background-color: #198754 !important;
      border-color: #198754 !important;
      color: #ffffff !important;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .btn-add-cart-green:hover,
    .btn-add-cart-green:focus,
    .btn-add-cart-green:active {
      background-color: #157347 !important;
      border-color: #146c43 !important;
      color: #ffffff !important;
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(25, 135, 84, 0.25);
    }

    /* Cards Responsive Layout */
    .pkg-card {
      border-radius: 14px !important;
      border: 1px solid #e2e8f0;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .pkg-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .pkg-card .card-header {
      background: #ffffff;
      border: none;
    }

    .card-action-footer {
      margin-top: auto;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
    }

    /* Quick action buttons in header */
    .quick-action-btns {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .lab-card {
        padding: 18px 14px !important;
        border-radius: 14px !important;
      }

      .lab-card h1 {
        font-size: 1.45rem !important;
        line-height: 1.3;
      }

      .lab-logo-wrapper {
        text-align: left !important;
        margin-top: 6px;
      }

      .lab-logo-img {
        max-height: 60px;
        max-width: 130px;
      }

      .quick-action-btns {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 8px !important;
        width: 100%;
        margin-top: 14px !important;
      }

      .quick-action-btns .btn {
        font-size: 13px !important;
        padding: 9px 8px !important;
        width: 100% !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
      }

      .nav-lab-tabs {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        white-space: nowrap !important;
        border-radius: 10px 10px 0 0;
        scrollbar-width: none;
      }

      .nav-lab-tabs::-webkit-scrollbar {
        display: none;
      }

      .nav-lab-tabs .nav-item {
        flex: 0 0 auto !important;
      }

      .nav-lab-tabs .nav-link {
        font-size: 13px !important;
        padding: 11px 14px !important;
      }

      .tab-content {
        padding: 16px 12px !important;
        border-radius: 0 0 10px 10px;
      }

      .pkg-card {
        margin-bottom: 6px;
      }

      .pkg-card .card-body {
        padding: 12px !important;
      }

      .card-action-footer {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        align-items: stretch !important;
      }

      .card-action-footer .price-box {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        width: 100%;
      }

      .card-action-footer .btn-group-action {
        display: flex !important;
        gap: 8px !important;
        width: 100% !important;
      }

      .card-action-footer .btn-group-action .btn {
        flex: 1 1 50% !important;
        padding: 8px 6px !important;
        font-size: 12px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: nowrap;
        border-radius: 8px;
      }

      .trust-card {
        padding: 14px !important;
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>

@php
use Carbon\Carbon;

// Force Indian Timezone
$now = Carbon::now('Asia/Kolkata');

$today = $now->format('l'); 
$currentTime = $now->format('H:i');

$todayTiming = $lab->labTimings->firstWhere('day', $today);

$isOpenNow = false;
$todayOpen = null;
$todayClose = null;

if (
    $todayTiming &&
    !$todayTiming->is_closed &&
    is_array($todayTiming->slots) &&
    count($todayTiming->slots)
) {
    foreach ($todayTiming->slots as $slot) {
        if (!empty($slot['open']) && !empty($slot['close'])) {

            $open  = Carbon::createFromFormat('H:i', $slot['open'], 'Asia/Kolkata');
            $close = Carbon::createFromFormat('H:i', $slot['close'], 'Asia/Kolkata');

            if ($now->between($open, $close)) {
                $isOpenNow = true;
                $todayOpen = $slot['open'];
                $todayClose = $slot['close'];
                break;
            }

            // fallback display
            $todayOpen ??= $slot['open'];
            $todayClose ??= $slot['close'];
        }
    }
}

$serviceIcons = [
    'MRI'                    => 'bi-magnet',
    'Laboratory'             => 'bi-flask',
    'CT Scan'                => 'bi-bounding-box',
    'PET CT Scan'            => 'bi-activity',
    'Ultrasound & Doppler'   => 'bi-soundwave',
    'X-Ray'                  => 'bi-x-square',
    'Mammography'            => 'bi-heart',
    'Nuclear Medicine'       => 'bi-radioactive',
    'Cardiology Test'        => 'bi-heart-pulse',
    'Neurology Test'         => 'bi-diagram-3',
    'Dental'                 => 'bi-emoji-smile',
    'DEXA Scan'              => 'bi-activity',
];

$facilityIcons = [
    'Washroom'               => 'bi-person-bounding-box',   
    'Waiting Area'           => 'bi-people',                
    'Changing Room'          => 'bi-person-check',   
    'Cafeteria'              => 'bi-cup-hot',             
    'Mobile Charging Station'=> 'bi-battery-charging',    
    'Rest Room'              => 'bi-door-closed',        
];

$paymentIcons = [
    'Credit/Debit Cards' => 'bi-credit-card',    
    'Cash'               => 'bi-cash-stack',     
    'Paytm'              => 'bi-wallet2',       
    'PhonePe'            => 'bi-phone',          
    'UPI'                => 'bi-upc-scan',       
];

$certificationIcons = [
    'NABL'            => 'bi-patch-check-fill',
    'NABH'            => 'bi-shield-check',
    'CAP'             => 'bi-award-fill',
    'ISO/IEC 27001'   => 'bi-lock-fill',
    'ISO 9001'        => 'bi-gear-fill',
];

@endphp

<div class="container my-3 my-md-5">

    <!-- MAIN LISTING CARD -->
    <div class="card lab-card mb-4 border-0 p-3 p-md-4">
      <div class="card-body p-1 p-md-3">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
          <div class="flex-grow-1">
            <h1 class="h3 mb-2 text-dark fw-bold" style="font-size: 1.85rem; color: #111827;">
              {{ $lab->name }}
            </h1>

            <div class="small text-muted" style="font-size: 1rem;">
              <i class="bi bi-geo-alt text-primary me-1"></i> {{ $lab->address }}<br>

              <div class="certificates mt-2">
                @if(!empty($lab->landing_certifications))
                  <div class="fw-semibold d-block mt-1">
                    <h6 class="fw-bold text-dark my-2"><i class="bi bi-file-earmark-check-fill me-1 text-primary"></i> Certifications & Accreditations</h6>

                    <div class="d-flex flex-wrap gap-1">
                      @foreach($lab->landing_certifications as $cert)
                          <span class="badge rounded-pill bg-light text-dark border">
                              <i class="bi {{ $certificationIcons[$cert] ?? 'bi-patch-check' }} text-primary me-1"></i>
                              {{ $cert }}
                          </span>
                      @endforeach
                    </div>
                  </div>
                @endif
              </div>

              <div class="easy-booking mt-2">
                @if(!empty($lab->extra_description) && is_array($lab->extra_description))
                    @foreach($lab->extra_description as $item)
                        <div class="fw-semibold text-dark d-block mt-1 small">
                            <i class="bi bi-lightning-charge-fill me-1 text-warning"></i>

                            @if(!empty($item['link']))
                                <a href="{{ $item['link'] }}"
                                   target="_blank"
                                   class="text-dark text-decoration-none">
                                    {{ $item['title'] ?? '' }}
                                </a>
                            @else
                                {{ $item['title'] ?? '' }}
                            @endif
                        </div>
                    @endforeach
                @endif
              </div>
      
              @if($todayTiming)
                  @if($isOpenNow)
                      <span class="badge badge-open mt-3 p-2 d-inline-flex align-items-center">
                          <i class="bi bi-clock-history me-1"></i>
                          Open Now •
                          {{ Carbon::createFromFormat('H:i', $todayOpen, 'Asia/Kolkata')->format('h:i A') }}
                          –
                          {{ Carbon::createFromFormat('H:i', $todayClose, 'Asia/Kolkata')->format('h:i A') }}
                      </span>
                  @else
                      <span class="badge bg-danger mt-3 p-2 d-inline-flex align-items-center">
                          <i class="bi bi-clock-history me-1"></i>
                          Closed Now
                          @if($todayOpen && $todayClose)
                              • Opens
                              {{ Carbon::createFromFormat('H:i', $todayOpen, 'Asia/Kolkata')->format('h:i A') }}
                          @endif
                      </span>
                  @endif
              @endif

            </div>
          </div>

          <div class="lab-logo-wrapper text-md-end">
                @if(!empty($lab->logo))
                    <a href="{{ route('tests.lab', $lab->url) }}"
                       title="View Tests from {{ $lab->name }}">
                        <img
                            src="{{ asset('storage/' . $lab->logo) }}"
                            alt="{{ $lab->name }} Logo"
                            class="lab-logo-img">
                    </a>
                @else
                    <div class="fw-bold text-dark fs-5">
                        {{ $lab->name }}
                    </div>
                @endif
            </div>
         </div>

        <!-- Action buttons row (Responsive Grid on mobile) -->
        <div class="quick-action-btns mt-3 mt-md-4">
          <a href="tel:{{ $appSettings->primary_phone ?? 'N/A' }}" class="btn btn-outline-primary px-3 py-2">
            <i class="bi bi-telephone-fill me-1"></i> Call
          </a>
          @php
              $siteWa = !empty($appSettings->primary_phone) ? preg_replace('/[^0-9]/', '', $appSettings->primary_phone) : '1234567890';
          @endphp
          <a href="https://wa.me/{{ $siteWa }}" target="_blank" class="btn btn-outline-success px-3 py-2"> 
            <i class="bi bi-whatsapp me-1"></i> WhatsApp
          </a>
          @if(!empty($lab->navigation))
            <a href="{{ $lab->navigation }}" target="_blank" rel="noopener" class="btn btn-outline-primary px-3 py-2">
              <i class="bi bi-geo-alt-fill me-1"></i> Directions
            </a>
          @endif

          <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#enquiryModal" class="btn btn-outline-danger px-3 py-2">
            <i class="bi bi-chat-dots-fill me-1"></i> Enquiry 
          </a>
        </div>

      </div>
    </div>

    @if(!empty($lab->trust_matter))
      <div class="my-4">
          <div class="trust-card">
              <div class="trust-icon">
                  <i class="bi bi-shield-check"></i>
              </div>

              <div class="trust-content">
                  <h6 class="mb-1 fw-bold text-dark">Why Patients Trust {{ $lab->name }}</h6>
                  <p class="mb-0">
                      {{ $lab->trust_matter }}
                  </p>
              </div>
          </div>
      </div>
    @endif

    <!-- TABS (Scrollable on mobile) -->
    <ul class="nav nav-pills nav-justified bg-white shadow-sm nav-lab-tabs" id="labTab" role="tablist">

      <li class="nav-item"><button class="nav-link active" id="overview-tab" data-bs-toggle="tab"
          data-bs-target="#overview">Overview</button></li>

      <li class="nav-item"><button class="nav-link" id="lab-tests-tab" data-bs-toggle="tab"
          data-bs-target="#lab-tests">Lab Tests</button></li>

      <!-- HEALTH PACKAGES TAB -->
      <li class="nav-item">
        <button class="nav-link" id="packages-tab" data-bs-toggle="tab" data-bs-target="#packages">
          Health Packages
        </button>
      </li>

      <li class="nav-item"><button class="nav-link" id="services-tab" data-bs-toggle="tab"
          data-bs-target="#services">Services</button></li>

      <li class="nav-item"><button class="nav-link" id="gallery-tab" data-bs-toggle="tab"
          data-bs-target="#gallery">Gallery</button></li>

    </ul>

    <!-- TAB CONTENT -->
    <div class="bg-white shadow-sm rounded-bottom p-3 p-md-4 tab-content" id="labTabContent">

      <!-- Overview -->
      <div class="tab-pane fade show active" id="overview">
        <h5 class="mb-3 text-dark fw-bold">About {{ $lab->name }}</h5>
        <div class="text-secondary mb-4">
          {!! $lab->about_us !!}
        </div>

        <h6 class="mt-3 text-dark fw-bold">Why Choose Us</h6>
        <ul class="text-secondary mb-4">
          <li>Accurate reports with double verification</li>
          <li>Experienced pathologists and trained technicians</li>
          <li>Secure digital reports via SMS & WhatsApp</li>
          <li>Affordable preventive health packages</li>
        </ul>

        @if($lab->home_collection_facility == 1)
            <div class="card p-3 border rounded-3 bg-light mb-4">
                <h6 class="text-dark fw-semibold mb-2"><i class="bi bi-house-check text-success me-1"></i> Home Collection Available</h6>
                <div class="small text-secondary">Charges: <span class="text-primary fw-bold">₹{{ $lab->home_collection_charges ?? 'NA' }}</span></div>
                <div class="small text-secondary">Timing: <span class="fw-medium">{{ $lab->home_collection_timing ?? 'NA' }}</span></div>
                <div class="small text-secondary">Sunday Timing: <span class="fw-medium">{{ $lab->home_collection_sunday_timing ?? 'NA' }}</span></div>
            </div>
        @endif

        <div class="card shadow-sm mb-4">

                  <!-- CARD HEADER -->
                  <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                      <h5 class="mb-0 text-dark fw-bold fs-6">
                          <i class="bi bi-clipboard2-pulse me-1 text-primary"></i> Lab Tests & Prices
                      </h5>

                      <a href="{{ route('tests.lab', $lab->url) }}"
                         class="text-primary fw-semibold small text-decoration-none">
                          View All →
                      </a>
                  </div>

                  <!-- CARD BODY -->
                  <div class="card-body p-3">
                      <div class="row g-3">

                          @foreach($lab->labTestMappings->take(6) as $mapping)
                             
                                @php
                                    $test = $mapping->test;
                                    $labLogo = $mapping->lab?->logo;
                                @endphp
                                
                                @if(!$test)
                                    @continue
                                @endif
                              @php
                                  $cartKey = collect(session('cart', []))->search(fn($i) => ($i['type'] ?? '') === 'test' && ($i['test_id'] ?? '') == $test->id);
                              @endphp
                              <div class="col-12 col-md-6 col-lg-4 d-flex">
                                  <div class="card pkg-card text-start shadow-sm w-100">

                                      <div class="card-header bg-white border-0 pb-0 pt-3 px-3">
                                          <h6 class="fw-bold text-dark mb-2 text-truncate" style="font-size: 15px; line-height: 1.4;" title="{{ $test?->test_name }}">
                                              <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none text-dark fw-bold">
                                                  {{ $test?->test_name ?? 'Test Not Available' }}
                                              </a>
                                          </h6>
                                          <hr class="mt-0 mb-2">
                                      </div>

                                      <div class="card-body p-3 pt-0 d-flex flex-column justify-content-between">

                                          <p class="text-primary mb-2 fw-semibold small">
                                              <i class="fa fa-flask me-1"></i> Includes:
                                              {{ is_array($test->including_parameter)
                                                  ? count($test->including_parameter)
                                                  : 1 }}
                                              Parameters
                                          </p>

                                          <div class="card-action-footer d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mt-3 pt-2 gap-2">

                                              <div class="price-box">
                                                  @if($mapping->mrp_price && $mapping->mrp_price > $mapping->offer_price)
                                                      <small class="text-muted text-decoration-line-through d-block me-2 me-sm-0" style="font-size: 11px;">
                                                          ₹{{ number_format($mapping->mrp_price) }}
                                                      </small>
                                                  @endif
                                                  <span class="fw-bold text-primary fs-5">
                                                      ₹{{ number_format($mapping->offer_price) }}
                                                  </span>
                                              </div>

                                              <div class="btn-group-action d-flex gap-2 w-100 w-sm-auto justify-content-end">
                                                  <a href="{{ route('test.show', $test->id) }}"
                                                     class="btn btn-sm btn-outline-primary flex-fill flex-sm-grow-0 text-nowrap">
                                                      View Detail
                                                  </a>

                                                  @if($cartKey)
                                                      <a href="{{ route('cart.remove', $cartKey) }}" class="btn btn-sm btn-danger text-white text-decoration-none flex-fill flex-sm-grow-0 text-nowrap">
                                                          <i class="fa-solid fa-trash me-1"></i> Remove
                                                      </a>
                                                  @else
                                                      <button type="button" class="btn btn-sm btn-success btn-add-cart-green text-white fw-semibold flex-fill flex-sm-grow-0 text-nowrap"
                                                              data-mapping-id="{{ $mapping->id }}"
                                                              onclick="addToCartGlobal('mapping', {{ $mapping->id }})">
                                                          <i class="fa fa-cart-plus me-1"></i> Add to Cart
                                                      </button>
                                                  @endif
                                              </div>

                                          </div>

                                      </div>
                                  </div>
                              </div>

                          @endforeach

                      </div>
                  </div>

                  <!-- CARD FOOTER -->
                  <div class="card-footer bg-white text-center py-3">
                      <a href="{{ route('tests.lab', $lab->url) }}"
                         class="btn btn-primary btn-sm px-4 rounded-pill">
                          <i class="bi bi-list-ul me-1"></i> View All Tests
                      </a>
                  </div>
            </div>


<div class="mb-5">

    <div class="card shadow-sm">

        <!-- SECTION HEADER -->
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-bag-heart me-1 text-primary"></i> Health Checkup Packages
            </h5>
        </div>

        <!-- SECTION BODY -->
        <div class="card-body p-3">

            @if($packageMappings->count())
                <div class="row g-3">

                    @foreach($packageMappings as $mapping)
                        @php
                            $package = $mapping->package;
                        @endphp

                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <div class="card pkg-card shadow-sm w-100">

                                <div class="card-header bg-white border-0 pb-0 pt-3 px-3">
                                    <h6 class="fw-bold text-dark mb-2 text-truncate" title="{{ $package->package_name }}">
                                        {{ $package->package_name }}
                                    </h6>
                                    <hr class="mt-0 mb-2">
                                </div>

                                <!-- PACKAGE BODY -->
                                <div class="card-body p-3 pt-0 d-flex flex-column justify-content-between">

                                    <p class="text-primary fw-semibold small mb-2">
                                        Includes: {{ max($package->total_parameter, 1) }} Parameters
                                    </p>

                                    <!-- Price and action -->
                                    <div class="card-action-footer d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mt-3 pt-2 gap-2">
                                        <div class="price-box">
                                            @if($package->mrp_price && $package->mrp_price > $package->offer_price)
                                                <small class="text-muted text-decoration-line-through d-block me-2 me-sm-0" style="font-size: 11px;">
                                                    ₹{{ number_format($package->mrp_price) }}
                                                </small>
                                            @endif
                                            <span class="fw-bold text-primary fs-5">
                                                ₹{{ number_format($package->offer_price) }}
                                            </span>
                                        </div>

                                        <div class="btn-group-action d-flex gap-2 w-100 w-sm-auto justify-content-end">
                                            <a href="{{ route('package.details', $package->id) }}"
                                               class="btn btn-sm btn-outline-primary flex-fill flex-sm-grow-0 text-nowrap">
                                                View Detail
                                            </a>
                                            <a href="{{ route('package.labs', $package->id) }}"
                                               class="btn btn-sm btn-success btn-add-cart-green fw-semibold flex-fill flex-sm-grow-0 text-nowrap">
                                                <i class="fa fa-calendar-check me-1"></i> Book
                                            </a>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>
            @else
                <p class="text-muted mb-0 py-2">No health packages available for this lab.</p>
            @endif

        </div>
    </div>

</div>

       @if(!empty($lab->services))
<div class="mb-5">

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-grid-3x3-gap me-1 text-primary"></i> Our Services
            </h5>
        </div>

        <div class="card-body p-3">
            <div class="row g-3">

                @foreach($lab->services as $service)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $serviceIcons[$service] ?? 'bi-check-circle' }} text-primary fs-2 mb-2"></i>
                                <div class="fw-semibold text-dark small">{{ $service }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</div>
@endif

@if(isset($branches) && $branches->count())
<div class="mb-5">

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-diagram-3 me-1 text-primary"></i> Our Branches
            </h5>
        </div>

        <div class="card-body p-3">
            <div class="row g-3">

                @foreach($branches as $branch)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border p-3">

                            <div class="card-body p-0 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">
                                        {{ $branch->name }}
                                    </h6>

                                    <p class="small text-muted mb-3">
                                        <i class="bi bi-geo-alt-fill me-1 text-primary"></i>
                                        {{ $branch->address }}
                                    </p>
                                </div>

                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('lab.show', $branch->url) }}"
                                       class="btn btn-sm btn-outline-primary flex-fill">
                                        View
                                    </a>

                                    @if($branch->navigation)
                                        <a href="{{ $branch->navigation }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-secondary flex-fill">
                                            Directions
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

</div>
@endif

 @if(!empty($lab->facility))
<div class="mb-5">

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-building-check me-1 text-primary"></i> Facilities
            </h5>
        </div>

        <div class="card-body p-3">
            <div class="row g-3">

                @foreach($lab->facility as $facilities)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $facilityIcons[$facilities] ?? 'bi-check-circle' }} text-primary fs-2 mb-2"></i>
                                <div class="fw-semibold text-dark small">{{ $facilities }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</div>
@endif

 @if(!empty($lab->payment_modes))
<div class="mb-5">

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-credit-card me-1 text-primary"></i> Payment Modes
            </h5>
        </div>

        <div class="card-body p-3">
            <div class="row g-3">

                @foreach($lab->payment_modes as $payment)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $paymentIcons[$payment] ?? 'bi-check-circle' }} text-primary fs-2 mb-2"></i>
                                <div class="fw-semibold text-dark small">{{ $payment }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</div>
@endif

@if(!empty($lab->labTimings) && $lab->labTimings->count())
<div class="mb-5">

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-clock-history me-1 text-primary"></i> Lab Timings
            </h5>
        </div>

        <div class="card-body p-3">
            <div class="row g-3">

                @foreach($lab->labTimings as $timing)
                    @php
                        $slots = is_array($timing->slots) ? $timing->slots : json_decode($timing->slots, true);
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card text-center h-100 shadow-sm border p-3">
                            <div class="fw-bold text-dark mb-1 small">{{ $timing->day }}</div>

                            @if($timing->is_closed || empty($slots))
                                <span class="badge bg-danger">Closed</span>
                            @else
                                @foreach($slots as $slot)
                                    @if(!empty($slot['open']) && !empty($slot['close']))
                                        <span class="badge bg-success mb-1 d-block text-truncate" style="font-size: 11px;">
                                            {{ \Carbon\Carbon::createFromFormat('H:i', $slot['open'], 'Asia/Kolkata')->format('h:i A') }}
                                            –
                                            {{ \Carbon\Carbon::createFromFormat('H:i', $slot['close'], 'Asia/Kolkata')->format('h:i A') }}
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</div>
@endif


<div class="mb-5">

    <div class="card shadow-sm">

        <!-- CARD HEADER -->
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-dark fw-bold fs-6">
                <i class="bi bi-images me-1 text-primary"></i> Gallery
            </h5>
        </div>

        <!-- CARD BODY -->
        <div class="card-body p-3">

            @if(!empty($lab->lab_photo) && count($lab->lab_photo))
                <div class="row g-3">

                    @foreach($lab->lab_photo as $index => $photo)
                        <div class="col-6 col-md-4 col-lg-3">

                            <div class="card gallery-card h-100 shadow-sm border-0">
                               <img src="{{ asset('storage/' . $photo) }}"
                                      class="gallery-img"
                                      alt="{{ $lab->name }} Photo {{ $index + 1 }}"
                                      data-bs-toggle="modal"
                                      data-bs-target="#galleryModal"
                                      data-src="{{ asset('storage/' . $photo) }}">
                            </div>

                        </div>
                    @endforeach

                </div>
            @else
                <p class="text-muted mb-0 py-2">No photos available.</p>
            @endif

        </div>
    </div>

</div>

      </div>


      <!-- Lab Tests Tab -->
      <div class="tab-pane fade" id="lab-tests">
        <h5 class="mb-3 text-dark fw-bold">Lab Tests & Prices</h5>
        
             <div class="row g-3">
                    @foreach($lab->labTestMappings as $mapping)
                       
                        @php
                            $test = $mapping->test;
                            $labLogo = $mapping->lab?->logo;
                        @endphp
                        
                        @if(!$test)
                            @continue
                        @endif
                       <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <div class="card pkg-card text-start shadow-sm w-100">

                        @php
                            $cartKey = collect(session('cart', []))->search(fn($i) => ($i['type'] ?? '') === 'test' && ($i['test_id'] ?? '') == $test->id);
                        @endphp
                        <div class="card-header bg-white border-0 pb-0 pt-3 px-3">
                            <h5 class="fw-bold text-dark mb-2 text-truncate" style="font-size: 15px; line-height: 1.4;" title="{{ $test?->test_name }}">
                                <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none text-dark fw-bold">
                                    {{ $test?->test_name ?? 'Test Not Available' }}
                                </a>
                            </h5>
                            <hr class="mt-0 mb-2">
                        </div>

                        <div class="card-body p-3 pt-0 d-flex flex-column justify-content-between">

                            <p class="text-primary mb-2 fw-semibold small">
                                <i class="fa fa-flask me-1"></i> Includes: {{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }} Parameters
                            </p>

                            <div class="card-action-footer d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mt-3 pt-2 gap-2">
                                <div class="price-box">
                                    @if($mapping->mrp_price && $mapping->mrp_price > $mapping->offer_price)
                                        <small class="text-muted text-decoration-line-through d-block me-2 me-sm-0" style="font-size: 11px;">
                                            ₹{{ number_format($mapping->mrp_price) }}
                                        </small>
                                    @endif
                                    <span class="fw-bold text-primary fs-5">
                                        ₹{{ number_format($mapping->offer_price) }}
                                    </span>
                                </div>

                                <div class="btn-group-action d-flex gap-2 w-100 w-sm-auto justify-content-end">
                                    <a class="btn btn-sm btn-outline-primary flex-fill flex-sm-grow-0 text-nowrap" href="{{ route('test.show', $test->id) }}">View Detail</a>
                                    @if($cartKey)
                                        <a href="{{ route('cart.remove', $cartKey) }}" class="btn btn-sm btn-danger text-white text-decoration-none flex-fill flex-sm-grow-0 text-nowrap">
                                            <i class="fa-solid fa-trash me-1"></i> Remove
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success btn-add-cart-green text-white fw-semibold flex-fill flex-sm-grow-0 text-nowrap"
                                                data-mapping-id="{{ $mapping->id }}"
                                                onclick="addToCartGlobal('mapping', {{ $mapping->id }})">
                                            <i class="fa fa-cart-plus me-1"></i> Add to Cart
                                        </button>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                    @endforeach
               
         
        </div>
        <div class="mt-3 text-center text-md-start">
          <a href="{{ route('tests.lab', $lab->url) }}" class="btn btn-primary btn-sm px-4 rounded-pill">
            <i class="bi bi-list-ul me-1"></i> View All Tests
          </a>
        </div>
      </div>

      <!-- Services Tab -->
      @if(!empty($lab->services))
      <div class="mb-5 tab-pane fade" id="services">
          <h5 class="mb-3 text-dark fw-bold">Our Services</h5>

          <div class="row g-3">
              @foreach($lab->services as $service)
                  <div class="col-6 col-md-4 col-lg-3">
                      <div class="card shadow-sm border text-center p-3 h-100">
                          <div class="mb-2">
                              <i class="bi {{ $serviceIcons[$service] ?? 'bi-check-circle' }} 
                                 text-primary fs-2"></i>
                          </div>
                          <div class="fw-semibold text-dark small">
                              {{ $service }}
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>
      </div>
      @endif

      <!-- Health Packages Tab -->
      <div class="tab-pane fade" id="packages">

        <h5 class="mb-3 text-dark fw-bold">Health Checkup Packages</h5>

        @if($packageMappings->count())
            <div class="row g-3">

                @foreach($packageMappings as $mapping)
                    @php
                        $package = $mapping->package;
                        $labLogo = $package->image;
                    @endphp

                    <div class="col-12 col-md-6 col-lg-4 d-flex">
                        <div class="card pkg-card shadow-sm w-100">

                                    <div class="card-header bg-white border-0 pb-0 pt-3 px-3">
                                        <h5 class="fw-bold text-dark mb-2 text-truncate" title="{{ $package->package_name }}">{{ $package->package_name }}</h5>
                                        <hr class="mt-0 mb-2">
                                    </div>

                                    @if($labLogo)
                                        <img src="{{ asset('storage/' . $labLogo) }}" class="card-img-top px-3" alt="Lab">
                                    @endif

                                    <div class="card-body p-3 pt-0 d-flex flex-column justify-content-between">
                                        <p class="text-primary mb-1 fw-semibold small">
                                            Includes: {{ max($package->total_parameter, 1) }} Parameters
                                        </p>

                                        <div class="card-action-footer d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mt-3 pt-2 gap-2">
                                            <div class="price-box">
                                                @if($package->mrp_price && $package->mrp_price > $package->offer_price)
                                                    <small class="text-muted text-decoration-line-through d-block me-2 me-sm-0" style="font-size: 11px;">
                                                        ₹{{ number_format($package->mrp_price) }}
                                                    </small>
                                                @endif
                                                <span class="fw-bold text-primary fs-5">₹{{ number_format($package->offer_price) }}</span>
                                            </div>

                                            <div class="btn-group-action d-flex gap-2 w-100 w-sm-auto justify-content-end">
                                                <a class="btn btn-sm btn-outline-primary flex-fill flex-sm-grow-0 text-nowrap"
                                                   href="{{ route('package.details', $package->id) }}">
                                                    View Detail
                                                </a>
                                                <a class="btn btn-sm btn-success btn-add-cart-green fw-semibold flex-fill flex-sm-grow-0 text-nowrap" href="{{ route('package.labs', $package->id) }}">
                                                    <i class="fa fa-calendar-check me-1"></i> Book
                                                </a>
                                            </div>
                                        </div>

                                    </div>

                        </div>
                    </div>

                @endforeach

            </div>
        @else
            <p class="text-muted py-2">No health packages available for this lab.</p>
        @endif
      </div>

      <!-- Gallery Tab -->
      <div class="tab-pane fade" id="gallery">
          <h5 class="mb-3 text-dark fw-bold">Gallery</h5>

          @if(!empty($lab->lab_photo) && count($lab->lab_photo))
              <div class="row g-3">
                  @foreach($lab->lab_photo as $index => $photo)
                      <div class="col-6 col-md-4 col-lg-3">
                          <div class="gallery-card shadow-sm">
                               <img src="{{ asset('storage/' . $photo) }}"
                                    class="gallery-img"
                                    alt="{{ $lab->name }} Photo {{ $index + 1 }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#galleryModal"
                                    data-src="{{ asset('storage/' . $photo) }}">
                          </div>
                      </div>
                  @endforeach

              </div>
          @else
              <p class="text-muted py-2">No photos available.</p>
          @endif
      </div>

      <!-- Gallery Modal -->
      <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
              <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
              <img src="" id="galleryModalImg" class="img-fluid w-100 rounded" alt="Gallery Image">
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Back Button -->
    <div class="text-center mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">← Back</a>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var galleryModal = document.getElementById('galleryModal');
    var galleryModalImg = document.getElementById('galleryModalImg');

    if (galleryModal && galleryModalImg) {
        galleryModal.addEventListener('show.bs.modal', function (event) {
            var img = event.relatedTarget; // clicked image
            var src = img.getAttribute('data-src');
            galleryModalImg.src = src;
            galleryModalImg.alt = img.alt;
        });
    }
});
</script>

@endsection
