@extends('patient.layouts.app')

@section('title', ucfirst($test->test_name))

@section('content')
<style>
body {
      background-color: #f7f7f7;
     /* font-size: 14px;*/
    }

    .page-wrapper {
      padding: 20px 0;
    }

    .card-soft {
      border-radius: 12px;
      border: 1px solid #eee;
      box-shadow: 0 2px 10px rgba(0, 0, 0, .03);
      background: #fff;
    }

    .tag-pill {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      border: 1px solid #edf6fb;
      background: #f0f7fc;
      font-size: 11px;
      margin: 0 6px 6px 0;
      color: #0b75b8;
    }

    .price-old {
      text-decoration: line-through;
      color: #9f9f9f;
      font-size: 13px;
    }

    .price-new {
      color: #1F8A4D;
      font-weight: 700;
      font-size: 20px;
    }

    .section-heading {
      font-weight: 600;
      font-size: 16px;
      margin-bottom: 10px;
      text-align: center;
    }

    .sub-heading {
      font-weight: 600;
      font-size: 15px;
      margin-bottom: 10px;
    }

    .btn-primary-soft {
      background-color: #0b75b8;
      border-color: #0b75b8;
    }

    .btn-primary-soft:hover {
      background-color: #08689E;
      border-color: #08689E;
    }

    .badge-outline {
      border-radius: 999px;
      border: 1px solid #edf6fb;
      padding: 4px 10px;
      font-size: 11px;
      background-color: #fff;
      color: #0b75b8;
    }

    .sticky-sidebar {
      position: sticky;
      top: 20px;
    }

    .small-label {
      font-size: 11px;
      color: #666;
    }

    .contact-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,.06);
}

.form-floating > label {
    font-size: 13px;
}

.form-control {
    border-radius: 10px;
}

.btn-danger {
    border-radius: 10px;
}

  </style>

@php
    $mapping = $test->labTestMappings->first();
@endphp

<div class="container page-wrapper">
    <div class="row g-3">
      <!-- LEFT COLUMN -->
      <div class="col-lg-8">
        <!-- Test details -->
        <div class="card-soft p-3 mb-3">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="d-flex align-items-center gap-2">
              <button class="btn btn-link p-0 me-2 text-decoration-none">
                ←
              </button>
              <div>
                <h5 class="mb-0">{{ ucfirst($test->test_name) }}</h5>
                <div class="text-muted small">{{ ucfirst($test->test_type) }} | {{ $mapping?->department }} Lab</div>   
              </div>
            </div>
              <div class="text-end d-none d-lg-block">
                <!-- Price moved to sidebar -->
              </div>
          </div>
 
        @if(!empty($test->multiple_test_names))
          <div class="mb-2 fw-semibold small">Also Known As:</div>
              <div class="mb-3">
            @foreach($test->multiple_test_names as $mtnames)
                <span class="tag-pill">{{ ucfirst($mtnames['name'] ?? '') }}</span>
            @endforeach
              </div>
        @endif
          <p class="mb-0">
            {{ $test->description ?? 'No description available.' }}
          </p>
        </div>

        <!--  Parameters DROPDOWN -->
        <div class="card-soft p-3 mb-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="sub-heading mb-0">
              Includes <span class="fw-bold" style="color: #0B75B8;">{{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }}</span> Test Parameters
            </div>

            <button class="btn btn-sm btn-outline-secondary d-flex align-items-center" type="button"
              data-bs-toggle="collapse" data-bs-target="#cbcParamList" aria-expanded="false"
              aria-controls="cbcParamList">
              <span class="me-1">{{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }} Parameters</span>
              <span>&#9662;</span>
            </button>
          </div>

          <div class="small text-muted mb-1">{{ ucfirst($test->test_name) }}</div>
        @if(!empty($test->including_parameter))
              <div class="collapse mt-3" id="cbcParamList">
                <div class="row g-2 small">
                  <div class="col-md-6">
                    <ul class="list-unstyled mb-0">
                    @foreach($test->including_parameter as $param)
                      <li>{{ $loop->iteration }}. {{ ucfirst($param['name'] ?? '') }}</li>
                    @endforeach
                    </ul>
                  </div>
                </div>
              </div>
        @endif   
        </div>

        <!-- Test preparation -->
        <div class="card-soft p-3 mb-3">
          <div class="mb-2">
            <div class="fw-semibold mb-1">Test Preparation:</div>
            <div>{{ $mapping?->test_preparation ?? 'N/A' }}</div>
          </div>

          <div class="mb-2">
            <div class="fw-semibold mb-1">Reporting Time: <span>{{ format_reporting_time($mapping?->reporting_time, '24 Hrs') }}</span>
            </div>
          </div>


        </div>

        <!-- Packages section -->
       
         

         @if($packages->count())
<div class="text-center mb-2 section-heading">
    This Test Is Also Included In
</div>

<div class="row g-3 mb-4">
@foreach($packages as $package)
    <div class="col-md-4">
        <div class="card-soft p-3 h-100 d-flex flex-column">
            <div class="fw-semibold mb-1">
                {{ ucfirst($package->package_name) }}
            </div>

            <div class="small-label mb-3">Package</div>

            <div class="small mb-1">
                {{ $package->total_parameter ?: count($package->test_ids) }} Parameters Included
            </div>

            <div class="small mb-3">
                Report Time: {{ format_reporting_time($package->reporting_time, '24 Hrs') }}
            </div>

            <div class="mt-auto d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-success fs-5">
                    ₹{{ $package->offer_price }}
                    @if($package->mrp_price)
                        <span class="price-old ms-1">₹{{ $package->mrp_price }}</span>
                    @endif
                </span>

                <a href="#"
                   class="btn btn-sm btn-primary-soft text-white">
                    Book Now
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endif

</div>

      <!-- RIGHT COLUMN (SIDEBAR) -->
      <div class="col-lg-4">
        <div class="sticky-sidebar">
          <!-- Visit Type TOGGLE -->
          <div class="card-soft p-3 mb-3">

            <hr>

            <div class="mb-2">
              <label class="small-label mb-1">Tests</label>
              <select class="form-select form-select-sm">
                <option>{{ ucfirst($test->test_name) }}</option>
              </select>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4 mb-3 border-top pt-3">
                <div class="price-section">
                    <div class="price-old text-muted text-decoration-line-through mb-1" style="font-size: 13px; line-height: 1;">₹{{ $mapping?->mrp_price ?? 0 }}</div>
                    <div class="price-new text-success fw-bold mb-0" style="font-size: 24px; line-height: 1;">₹{{ $mapping?->offer_price ?? 0 }}</div>
                </div>
                <div>
                    <button type="button" 
                            class="btn btn-primary-soft text-white cart-btn card-action-btn" 
                            style="min-width: 140px; height: 44px; font-weight: 500;" 
                            data-selection-id="{{ $test->id }}" 
                            data-selection-type="test" 
                            data-btn-style="primary" 
                            data-default-text="<i class='fa fa-cart-plus me-1'></i> Add To Cart" 
                            onclick="toggleItemSelection({{ $test->id }}, '{{ addslashes($test->test_name) }}', 'test', {{ $mapping?->offer_price ?? $test->price ?? 0 }})">
                        <i class="fa fa-cart-plus me-1"></i> Add To Cart
                    </button>
                </div>
            </div>

            <div class="d-grid gap-2">
             <a href="tel:{{ preg_replace('/\s+/', '', $appSettings->primary_phone) }}"class="btn btn-outline-primary btn-sm">Call Customer Care</a>

            <!--   <a href="#" class="btn btn-outline-danger btn-sm">Request A Callback</a> -->
            </div>

            <hr>

            <div class="contact-card p-3">
    <div class="text-center mb-3">
        <h6 class="fw-semibold mb-1">Need Help With This Test?</h6>
        <p class="small text-muted mb-0">
            Our expert will call you shortly
        </p>
    </div>

    <form action="{{ route('test.submit') }}" method="POST">
        @csrf

        <!-- Full Name -->
        <div class="form-floating mb-3">
            <input type="text"
                   class="form-control"
                   name="full_name"
                   placeholder="Full Name"
                   required>
            <label>
                <i class="fas fa-user text-primary me-1"></i> Full Name
            </label>
        </div>

        <!-- Phone -->
        <div class="form-floating mb-3">
            <input type="tel"
                   class="form-control"
                   name="phone"
                   placeholder="Phone Number"
                   required>
            <label>
                <i class="fas fa-phone-alt text-primary me-1"></i> Phone Number
            </label>
        </div>

        <!-- Email -->
        <div class="form-floating mb-3">
            <input type="email"
                   class="form-control"
                   name="email"
                   placeholder="Email Address"
                   required>
            <label>
                <i class="fas fa-envelope text-primary me-1"></i> Email Address
            </label>
        </div>

        <!-- Message -->
        <div class="form-floating mb-3">
            <textarea class="form-control"
                      name="message"
                      placeholder="Message"
                      style="height: 90px"
                      required></textarea>
            <label>
                <i class="fas fa-comment-dots text-primary me-1"></i> Message
            </label>
        </div>

        <!-- CTA -->
        <button type="submit"
                class="btn btn-primary-soft text-white w-100 fw-semibold">
            <i class="fas fa-paper-plane me-2"></i>
            Request a Call Back
        </button>

        
    </form>
</div>

          </div>

        </div>
      </div>
    </div>
  </div>

@endsection
