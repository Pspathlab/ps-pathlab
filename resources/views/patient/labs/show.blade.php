@extends('patient.layouts.app')
@section('title', $lab->name)

@section('content')
  <style>
    body {
      background-color: #f5f6fa;
    }

    /* Main card styling */
    .lab-card {
      border-radius: 1.1rem;
      border-left: 5px solid #dc3545;
      /* danger */
      background: linear-gradient(135deg, #ffffff, #fff8f7);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.07);
    }

    .badge-open {
      background-color: rgba(25, 135, 84, 0.1);
      color: #198754;
      font-size: 0.85rem;
    }

    .chip {
      display: inline-block;
      padding: 0.2rem 0.65rem;
      border-radius: 999px;
      background-color: #f1f3f5;
      font-size: 0.8rem;
      margin: 0.1rem 0.25rem 0.1rem 0;
    }

    .nav-lab-tabs .nav-link {
      border-radius: 0;
      color: #495057;
      font-weight: 500;
      font-size: 1.05rem;
    }

    .nav-lab-tabs .nav-link.active {
      color: #0d6efd;
      /* primary */
      border-bottom: 3px solid #dc3545;
      /* danger */
      background-color: #fff;
    }

    .tab-pane {
      font-size: 0.98rem;
      line-height: 1.65;
    }

    .gallery-img {
      border-radius: 0.75rem;
      object-fit: cover;
      height: 240px;
      width: 100%;
    }

    .gallery-card {
      position: relative;
      overflow: hidden;
      border-radius: 0.85rem;
    }

    .gallery-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.55), transparent);
      color: #fff;
      display: flex;
      align-items: flex-end;
      padding: 0.5rem 0.75rem;
      font-size: 0.85rem;
    }
    .lab-logo-img {
    max-height: 100px;
    max-width: 200px;
    object-fit: contain;
    background: #fff;
    padding: 6px 10px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,.08);
    transition: transform .2s ease, box-shadow .2s ease;
}

.lab-logo-img:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 24px rgba(0,0,0,.12);
}
.gallery-card {
    overflow: hidden;
    border-radius: 12px;
    transition: transform .2s ease, box-shadow .2s ease;
}

.gallery-img {
    height: 180px;
    object-fit: cover;
}

.gallery-card:hover {
    transform: scale(1.03);
    box-shadow: 0 12px 28px rgba(0,0,0,.15);
}
.card .badge {
    font-size: 0.85rem;
    padding: 0.35rem 0.5rem;
    border-radius: 12px;
}

.trust-card {
    display: flex;
    gap: 16px;
    background: linear-gradient(135deg, #fff5f5, #ffffff);
    border-left: 5px solid #dc3545;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 8px 22px rgba(0,0,0,.06);
}

.trust-icon {
    min-width: 46px;
    height: 46px;
    background: rgba(220,53,69,.12);
    color: #4f0cd6;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 1.4rem;
}

.trust-content p {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #0a325a;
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

<div class="container my-4 my-md-5">

    <!-- MAIN LISTING CARD -->
    <div class="card lab-card mb-4 border-0" style="padding: 28px 28px;">
      <div class="card-body">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-4">
          <div>
            <h2 class="h3 mb-2 text-danger fw-bold" style="font-size: 1.9rem;">
              {{ $lab->name }}
            </h2>

            <div class="small text-muted" style="font-size: 1.1rem;">
            {{ $lab->address }}<br>

            <div class="certificates">
            @if(!empty($lab->landing_certifications))
                  <div class="fw-semibold text-danger d-block mt-1">
                    <h6 class="fw-semibold text-danger my-2"><i class="bi bi-file-earmark-check-fill me-1"></i> Certifications & Accreditations</h6>

                    @foreach($lab->landing_certifications as $cert)
                        <span class="badge rounded-pill bg-light text-dark me-2 mb-2 ">
                            <i class="bi {{ $certificationIcons[$cert] ?? 'bi-patch-check' }} text-danger me-1"></i>
                            {{ $cert }}
                        </span>
                    @endforeach
                  </div>
              @endif
            </div>

             <div class="easy-booking">
                @if(!empty($lab->extra_description) && is_array($lab->extra_description))
                    @foreach($lab->extra_description as $item)
                        <div class="fw-semibold text-danger d-block mt-1">
                            <i class="bi bi-lightning-charge-fill me-1"></i>

                            @if(!empty($item['link']))
                                <a href="{{ $item['link'] }}"
                                   target="_blank"
                                   class="text-danger">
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
                        <span class="badge badge-open mt-3 p-2">
                            <i class="bi bi-clock-history me-1"></i>
                            Open Now •
                            {{ Carbon::createFromFormat('H:i', $todayOpen, 'Asia/Kolkata')->format('h:i A') }}
                            –
                            {{ Carbon::createFromFormat('H:i', $todayClose, 'Asia/Kolkata')->format('h:i A') }}
                        </span>
                    @else
                        <span class="badge bg-danger mt-3 p-2">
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

          <div class="text-md-end">
                @if(!empty($lab->logo))
                    <a href="{{ route('tests.lab', $lab->url) }}"
                       title="View Tests from {{ $lab->name }}">
                        <img
                            src="{{ asset('storage/' . $lab->logo) }}"
                            alt="{{ $lab->name }} Logo"
                            class="lab-logo-img">
                    </a>
                @else
                    <div class="fw-semibold text-muted">
                        {{ $lab->name }}
                    </div>
                @endif
            </div>
         </div>



        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="tel:{{ $appSettings->primary_phone ?? 'N/A' }}" class="btn btn-outline-primary btn-lg px-4 py-2">
            <i class="bi bi-telephone-fill me-2"></i> Call
          </a>
          <a href="https://wa.me/{{ $appSettings->primary_phone }}" target="_blank" class="btn btn-outline-success btn-lg px-4 py-2"> 
            <i class="bi bi-whatsapp me-2"></i> WhatsApp
          </a>
            <a href="{{ $lab->navigation }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-lg px-4 py-2">
           <i class="bi bi-geo-alt-fill me-2"></i> Directions
            </a>

            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#enquiryModal" class="btn btn-outline-danger btn-lg px-4 py-2">
                <i class="bi bi-chat-dots-fill me-2"></i> Enquiry 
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
                    <h6 class="mb-1 fw-bold text-danger">Why Patients Trust {{ $lab->name }}</h6>
                    <p class="mb-0">
                        {{ $lab->trust_matter }}
                    </p>
                </div>
            </div>

        </div>
        @endif
    <!-- TABS -->
    <ul class="nav nav-pills nav-justified bg-white shadow-sm nav-lab-tabs" id="labTab" role="tablist">

      <li class="nav-item"><button class="nav-link active py-3" id="overview-tab" data-bs-toggle="tab"
          data-bs-target="#overview">Overview</button></li>

      <li class="nav-item"><button class="nav-link py-3" id="lab-tests-tab" data-bs-toggle="tab"
          data-bs-target="#lab-tests">Lab Tests</button></li>

      <!-- NEW HEALTH PACKAGES TAB -->
      <li class="nav-item">
        <button class="nav-link py-3" id="packages-tab" data-bs-toggle="tab" data-bs-target="#packages">
          Health Packages
        </button>
      </li>

      <li class="nav-item"><button class="nav-link py-3" id="services-tab" data-bs-toggle="tab"
          data-bs-target="#services">Services</button></li>

      <li class="nav-item"><button class="nav-link py-3" id="gallery-tab" data-bs-toggle="tab"
          data-bs-target="#gallery">Gallery</button></li>

    </ul>


    <!-- TAB CONTENT -->
    <div class="bg-white shadow-sm rounded-bottom p-3 p-md-4 tab-content" id="labTabContent">

      <!-- Overview -->
      <div class="tab-pane fade show active" id="overview">
        <h5 class="mb-2 text-primary">About {{ $lab->name }}</h5>
        {!! $lab->about_us !!}

        <h6 class="mt-3 text-danger">Why Choose Us</h6>
        <ul>
          <li>Accurate reports with double verification</li>
          <li>Experienced pathologists and trained technicians</li>
          <li>Secure digital reports via SMS & WhatsApp</li>
          <li>Affordable preventive health packages</li>
        </ul>
         
       <!--  <h6 class="mt-3 text-danger">Timings</h6>
        <p>Monday – Sunday: <strong>7:00 AM to 9:00 PM</strong></p> -->

        @if($lab->home_collection_facility == 1)
            <h6 class="mt-3 text-danger">Home Collection Available</h6>
            <h6 class="mt-3 text-danger">Home Collection Charges : ₹{{ $lab->home_collection_charges ?? 'NA' }}</h6>
            <h6 class="mt-3 text-danger">Home Collection Timing : {{ $lab->home_collection_timing ?? 'NA' }}</h6>
            <h6 class="mt-3 text-danger">Home Collection Sunday Timing : {{ $lab->home_collection_sunday_timing ?? 'NA' }}</h6>
        @endif

         <div class="card shadow-sm mb-4">

                  <!-- CARD HEADER -->
                  <div class="card-header bg-white d-flex justify-content-between align-items-center">
                      <h5 class="mb-0 text-dark fw-bold">
                          <i class="bi bi-clipboard2-pulse me-1 text-primary"></i> Lab Tests & Prices
                      </h5>

                      <a href="{{ route('tests.lab', $lab->url) }}"
                         class="text-danger fw-semibold small text-decoration-none">
                          View All →
                      </a>
                  </div>

                  <!-- CARD BODY -->
                  <div class="card-body">
                      <div class="row g-4">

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
                              <div class="col-md-4">
                                  <div class="card pkg-card text-start shadow-sm h-100" style="border-radius: 12px;">

                                      <div class="card-header bg-white border-0 pb-0 pt-3">
                                          <h6 class="fw-bold mb-2" style="font-size: 16px; line-height: 1.4;">
                                              <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none text-dark" title="Click to view details">
                                                  {{ $test?->test_name ?? 'Test Not Available' }}
                                              </a>
                                          </h6>
                                          <hr class="mt-0 mb-3">
                                      </div>

                                      <div class="card-body pt-0 d-flex flex-column justify-content-between">

                                          <p class="text-primary mb-2 fw-semibold small">
                                              <i class="fa fa-flask me-1"></i> Includes :
                                              {{ is_array($test->including_parameter)
                                                  ? count($test->including_parameter)
                                                  : 1 }}
                                              Parameters
                                          </p>

                                          <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">

                                              <div>
                                                  @if($mapping->mrp_price && $mapping->mrp_price > $mapping->offer_price)
                                                      <small class="text-muted text-decoration-line-through d-block" style="font-size: 11px;">
                                                          ₹{{ number_format($mapping->mrp_price) }}
                                                      </small>
                                                  @endif
                                                  <span class="fw-bold text-primary fs-6">
                                                      ₹{{ number_format($mapping->offer_price) }}
                                                  </span>
                                              </div>

                                              <div class="d-flex gap-2">
                                                  <a href="{{ route('test.show', $test->id) }}"
                                                     class="btn btn-sm btn-outline-primary">
                                                      View Detail
                                                  </a>

                                                  @if($cartKey)
                                                      <a href="{{ route('cart.remove', $cartKey) }}" class="btn btn-sm btn-danger text-white text-decoration-none">
                                                          <i class="fa-solid fa-trash me-1"></i> Remove
                                                      </a>
                                                  @else
                                                      <button type="button" class="btn btn-sm btn-primary text-white"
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
                  <div class="card-footer bg-white text-center">
                      <a href="{{ route('tests.lab', $lab->url) }}"
                         class="btn btn-danger btn-sm">
                          <i class="bi bi-list-ul me-1"></i> View All Tests
                      </a>
                  </div>
            </div>


<div class="mb-5">

    <div class="card shadow-sm">

        <!-- SECTION HEADER -->
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-bag-heart me-1"></i> Health Checkup Packages
            </h5>
        </div>

        <!-- SECTION BODY -->
        <div class="card-body">

            @if($packageMappings->count())
                <div class="row g-4">

                    @foreach($packageMappings as $mapping)
                        @php
                            $package = $mapping->package;
                        @endphp

                        <div class="col-md-4">
                            <div class="card h-100 pkg-card shadow-sm">

                                <div class="card-header bg-white border-0 pb-0">
                                    <h6 class="fw-bold text-dark mb-2">
                                      
                                        {{ $package->package_name }}
                                  
                                    </h6>
                                    <hr class="mt-0 mb-3">
                                </div>

                                <!-- PACKAGE IMAGE -->
                                {{-- @if($package->image)
                                    <img src="{{ asset('storage/' . $package->image) }}"
                                         class="card-img-top"
                                         alt="{{ $package->package_name }}">
                                @endif --}}

                                <!-- PACKAGE BODY -->
                                <div class="card-body text-start">

                                    <p class="main_color fw-semibold small mb-2">
                                        Includes : {{ max($package->total_parameter, 1) }} Parameters
                                    </p>

                                    <!-- PRICE -->
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <small class="text-muted text-decoration-line-through">
                                            ₹{{ $package->mrp_price }}
                                        </small>
                                        <span class="fw-bold text-danger fs-6">
                                            ₹{{ $package->offer_price }}
                                        </span>
                                    </div>

                                </div>

                                <!-- PACKAGE FOOTER -->
                                <div class="card-footer bg-white border-0 d-flex gap-2">
                                    <a href="{{ route('package.details', $package->id) }}"
                                       class="btn btn-sm btn-outline-danger w-50">
                                        View Detail
                                    </a>
                                    <a href="{{ route('package.labs', $package->id) }}"
                                       class="btn btn-sm btn-primary w-50">
                                        Book
                                    </a>
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>
            @else
                <p class="text-muted mb-0">No health packages available for this lab.</p>
            @endif

        </div>
    </div>

</div>

       @if(!empty($lab->services))
<div class="mb-5">

    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-grid-3x3-gap me-1"></i> Our Services
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @foreach($lab->services as $service)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $serviceIcons[$service] ?? 'bi-check-circle' }} text-danger fs-2 mb-2"></i>
                                <div class="fw-semibold small">{{ $service }}</div>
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
        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-diagram-3 me-1"></i> Our Branches
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @foreach($branches as $branch)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm border-0">

                            <div class="card-body">
                                <h6 class="fw-bold text-danger mb-1">
                                    {{ $branch->name }}
                                </h6>

                                <p class="small text-muted mb-2">
                                    <i class="bi bi-geo-alt-fill me-1"></i>
                                    {{ $branch->address }}
                                </p>

                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('lab.show', $branch->url) }}"
                                       class="btn btn-sm btn-outline-danger">
                                        View
                                    </a>

                                    @if($branch->navigation)
                                        <a href="{{ $branch->navigation }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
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

        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-grid-3x3-gap me-1"></i>Facilities
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @foreach($lab->facility as $facilities)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $facilityIcons[$facilities] ?? 'bi-check-circle' }} text-danger fs-2 mb-2"></i>
                                <div class="fw-semibold small">{{ $facilities }}</div>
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

        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-grid-3x3-gap me-1"></i>Payment Modes
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @foreach($lab->payment_modes as $payment)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 text-center border shadow-sm service-inner-card">
                            <div class="card-body p-3">
                                <i class="bi {{ $paymentIcons[$payment] ?? 'bi-check-circle' }} text-danger fs-2 mb-2"></i>
                                <div class="fw-semibold small">{{ $payment }}</div>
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

        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-clock-history me-1"></i> Lab Timings
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @foreach($lab->labTimings as $timing)
                    @php
                        $slots = is_array($timing->slots) ? $timing->slots : json_decode($timing->slots, true);
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card text-center h-100 shadow-sm border-0 p-3">
                            <div class="fw-semibold mb-1">{{ $timing->day }}</div>

                            @if($timing->is_closed || empty($slots))
                                <span class="badge bg-danger">Closed</span>
                            @else
                                @foreach($slots as $slot)
                                    @if(!empty($slot['open']) && !empty($slot['close']))
                                        <span class="badge bg-success mb-1 d-block">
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
        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary">
                <i class="bi bi-images me-1"></i> Gallery
            </h5>
        </div>

        <!-- CARD BODY -->
        <div class="card-body">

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
                <p class="text-muted mb-0">No photos available.</p>
            @endif

        </div>
    </div>

</div>




      </div>


      <!-- Lab Tests -->
      <div class="tab-pane fade" id="lab-tests">
        <h5 class="mb-2 text-dark fw-bold">Lab Tests & Prices</h5>
        
             <div class="row g-4">
                    @foreach($lab->labTestMappings as $mapping)
                       
                        @php
                            $test = $mapping->test;
                            $labLogo = $mapping->lab?->logo;
                        @endphp
                        
                        @if(!$test)
                            @continue
                        @endif
                       <div class="col-md-4">
                    <div class="card pkg-card text-start shadow-sm border-1 h-100">

                        @php
                            $cartKey = collect(session('cart', []))->search(fn($i) => ($i['type'] ?? '') === 'test' && ($i['test_id'] ?? '') == $test->id);
                        @endphp
                        <div class="card-header bg-white border-0 pb-0 pt-3">
                            <h5 class="fw-bold mb-2" style="font-size: 17px; line-height: 1.4;">
                                <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none text-dark" title="Click to view details">
                                    {{ $test?->test_name ?? 'Test Not Available' }}
                                </a>
                            </h5>
                            <hr class="mt-0 mb-3">
                        </div>

                        <div class="card-body pt-0 d-flex flex-column justify-content-between">

                            <p class="text-primary mb-2 fw-semibold small">
                                <i class="fa fa-flask me-1"></i> Includes : {{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }} Parameters
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top price-section">
                                <div>
                                    @if($mapping->mrp_price && $mapping->mrp_price > $mapping->offer_price)
                                        <small class="text-muted d-block text-decoration-line-through" style="font-size: 11px;">
                                            ₹{{ number_format($mapping->mrp_price) }}
                                        </small>
                                    @endif
                                    <span class="fw-bold text-primary fs-6">
                                        ₹{{ number_format($mapping->offer_price) }}
                                    </span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('test.show', $test->id) }}">View Detail</a>
                                    @if($cartKey)
                                        <a href="{{ route('cart.remove', $cartKey) }}" class="btn btn-sm btn-danger text-white text-decoration-none">
                                            <i class="fa-solid fa-trash me-1"></i> Remove
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-primary text-white"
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
        <div>
        <a href="{{ route('tests.lab', $lab->url) }}" class="btn btn-danger btn-sm mt-1">
          <i class="bi bi-list-ul me-1"></i> View All Tests
        </a>
        </div>
      </div>


      <!-- Reviews -->
      <!-- <div class="tab-pane fade" id="reviews">
        <h5 class="mb-2 text-primary">Ratings & Reviews</h5>
        <p>
          Overall Rating:
          <span class="fw-bold text-warning">
            <i class="bi bi-star-fill"></i> 4.6 / 5
          </span>
          (320 reviews)
        </p>

        <p>⭐⭐⭐⭐⭐ “Very quick home collection and on-time reports.”</p>
        <p>⭐⭐⭐⭐ “Helpful staff and clean, hygienic lab environment.”</p>

        <button class="btn btn-primary btn-sm mt-2">
          <i class="bi bi-pencil-square me-1"></i> Add Your Review
        </button>
      </div> -->


      <!-- Services -->
    



@if(!empty($lab->services))
<div class="mb-5 tab-pane fade" id="services">
     <h5 class="mb-2 text-primary">Our Services</h5>

    <div class="row g-3">
        @foreach($lab->services as $service)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card shadow-sm border-0 text-center p-3 h-100">
                    <div class="mb-2">
                        <i class="bi {{ $serviceIcons[$service] ?? 'bi-check-circle' }} 
                           text-danger fs-2"></i>
                    </div>
                    <div class="fw-semibold small">
                        {{ $service }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

      <!-- Health Packages -->
      <div class="tab-pane fade" id="packages">

    <h5 class="mb-3 text-primary">Health Checkup Packages</h5>

    @if($packageMappings->count())
        <div class="row g-4">

            @foreach($packageMappings as $mapping)
                @php
                    $package = $mapping->package;
                    $labLogo = $package->image;
                @endphp

                <div class="col-md-4 d-flex">
                    <div class="card pkg-card text-start shadow-sm border-1 w-100 d-flex flex-column justify-content-between" style="border-radius:12px;">

                        <div class="card-header bg-white border-0 pb-0">
                            <h5 class="fw-bold text-dark mb-2">{{ $package->package_name }}</h5>
                            <hr class="mt-0 mb-3">
                        </div>

                        @if($labLogo)
                            <img src="{{ asset('storage/' . $labLogo) }}" class="card-img-top px-3 object-fit-contain" style="height: 140px;" alt="Lab">
                        @endif

                        <div class="card-body d-flex flex-column flex-grow-1 justify-content-between">
                            <p class="main_color mb-1 fw-bold">
                                Includes : {{ max($package->total_parameter, 1) }} Parameters
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top price-section">
                                <div>
                                    <small class="text-muted d-block text-decoration-line-through">
                                        ₹{{ $package->mrp_price }}
                                    </small>
                                    <span class="fw-bold text-danger fs-6">₹{{ $package->offer_price }}</span>
                                </div>

                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-danger"
                                       href="{{ route('package.details', $package->id) }}">
                                        View Detail
                                    </a>
                                    <button class="btn btn-sm btn-primary" onclick="addToCartGlobal('package', {{ $package->id }})">
                                        <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            @endforeach

        </div>
    @else
        <p class="text-muted">No health packages available for this lab.</p>
    @endif
</div>




      <!-- Gallery -->
        <div class="tab-pane fade" id="gallery">
            <h5 class="mb-3 text-primary">Gallery</h5>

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
                <p class="text-muted">No photos available.</p>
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
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg">← Back</a>
    </div>

  </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var galleryModal = document.getElementById('galleryModal');
    var galleryModalImg = document.getElementById('galleryModalImg');

    galleryModal.addEventListener('show.bs.modal', function (event) {
        var img = event.relatedTarget; // clicked image
        var src = img.getAttribute('data-src');
        galleryModalImg.src = src;
        galleryModalImg.alt = img.alt;
    });
});
</script>

@endsection
