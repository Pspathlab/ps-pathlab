@extends('patient.layouts.app')
@section('title', $package->package_name)
@section('content')
<style>
    body { background-color: #f7f7f7; }
    .page-wrapper { padding: 20px 0; }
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
        border: 1px solid #e6fffa;
        background: #e6fffa;
        font-size: 11px;
        margin: 0 6px 6px 0;
        color: #0b5c56;
    }
    .price-old { text-decoration: line-through; color: #9f9f9f; font-size: 13px; }
    .price-new { color: #f53003; font-weight: 700; font-size: 20px; }
    .sub-heading { font-weight: 600; font-size: 15px; margin-bottom: 10px; }
    .btn-primary-soft { background-color: #0b5c56; border-color: #0b5c56; }
    .btn-primary-soft:hover { background-color: #08433e; border-color: #08433e; }
    .badge-outline {
        border-radius: 999px;
        border: 1px solid #e6fffa;
        padding: 4px 10px;
        font-size: 11px;
        background-color: #fff;
        color: #0b5c56;
    }
    .sticky-sidebar {
        position: sticky;
        top: 20px;
        align-self: flex-start;
    }
    .small-label {
      font-size: 11px;
      color: #666;
    }
</style>

@php
    $tests = \App\Models\Test::whereIn('id', $package->test_ids ?? [])->get();
    $categoryIds = is_array($package->category_ids)
        ? $package->category_ids
        : json_decode($package->category_ids ?? '[]', true);

    $categories = \App\Models\PackageCategory::whereIn('id', $categoryIds)->get();
@endphp

<div class="container page-wrapper">
    <div class="row g-3">

        <!-- LEFT COLUMN -->
        <div class="col-lg-8">

            <!-- PACKAGE DETAILS -->
            <div class="card-soft p-3 mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                 <div class="d-flex align-items-center gap-2">
                  <button class="btn btn-link p-0 me-2 text-decoration-none">
                    ←
                  </button>
                  <div>
                    <h5 class="mb-0">{{ ucfirst($package->package_name) }}</h5>
                  </div>
                  </div>
                    <div class="text-end">
                        <div class="price-old">₹{{ $package->mrp_price }}</div>
                        <div class="price-new">₹{{ $package->offer_price }}</div>
                    </div>
                </div>

                @if($categories->count())
                    <div class="mb-2 fw-semibold small">Categories:</div>
                    <div class="mb-3">
                        @foreach($categories as $category)
                            <span class="tag-pill d-inline-flex align-items-center gap-1">
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}" style="width: 16px; height: 16px; object-fit: contain; border-radius: 2px;">
                                @endif
                                <span>{{ ucfirst($category->category_name) }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif

                <p class="mb-0">{{ $package->description }}</p>
            </div>

            <!-- PARAMETERS -->
            <div class="card-soft p-3 mb-3">
                <div class="sub-heading mb-2">
                    Includes
                    <span class="fw-bold" style="color: #0B75B8;">{{ max($package->total_parameter, 1) }}</span>
                    Test Parameters
                </div>

                 <div class="small text-muted  mb-3">
                    {{ ucfirst($package->package_name) }}
                </div>

                <div class="accordion">
                    @foreach($tests as $index => $test)
                        @php
                            $parameters = is_array($test->including_parameter) ? $test->including_parameter : [];
                              $paramTotal = count($parameters) > 0 ? count($parameters) : 1;
                        @endphp

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#test{{ $index }}">
                                    {{ ucfirst($test->test_name) }}
                                    <span class="badge badge-outline ms-2">
                                        {{ $paramTotal }} Parameter{{ $paramTotal > 1 ? 's' : '' }}
                                    </span>
                                </button>
                            </h2>

                            <div id="test{{ $index }}" class="accordion-collapse collapse">
                                <div class="accordion-body small">
                                    <ul class="list-unstyled mb-0">
                                        @forelse($parameters as $i => $param)
                                            <li>{{ $i + 1 }}. {{ $param['name'] ?? '' }}</li>
                                        @empty
                                            <li>1. {{ ucfirst($test->test_name) }}</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- PREPARATION -->
            @if($package->preparation)
                <div class="card-soft p-3 mb-3">
                    <div class="fw-semibold mb-1">Preparation</div>
                    <div>{{ $package->preparation }}</div>
                </div>
            @endif

            <!-- REPORTING -->
            <div class="card-soft p-3 mb-3">
                <div class="fw-semibold">
                    Reporting Time:
                    <span>{{ format_reporting_time($package->reporting_time, '24 Hrs') }}</span>
                </div>
            </div>

        </div>
        <!-- END LEFT COLUMN -->

        <!-- RIGHT COLUMN -->
        <div class="col-lg-4">
            <div class="sticky-sidebar">

                <div class="card-soft p-3 mb-3">
                <hr>
                    <label class="small fw-semibold mb-1">Tests Included</label>
                    <select class="form-select form-select-sm mb-3">
                        @foreach($tests as $test)
                            <option>{{ ucfirst($test->test_name) }}</option>
                        @endforeach
                    </select>

                    <button type="button" 
                            class="btn btn-primary-soft text-white w-100 mb-2 border-0 card-action-btn" 
                            data-selection-id="{{ $package->id }}" 
                            data-selection-type="package" 
                            data-btn-style="primary" 
                            data-default-text="<i class='fa-solid fa-cart-shopping me-1'></i> Add to Cart" 
                            onclick="toggleItemSelection({{ $package->id }}, '{{ addslashes($package->package_name) }}', 'package', {{ $mapping?->offer_price ?? $package->offer_price ?? $package->price ?? 0 }})">
                        <i class="fa-solid fa-cart-shopping me-1"></i> Add to Cart
                    </button>

                    <a href="tel:{{ preg_replace('/\s+/', '', $appSettings->primary_phone) }}"
                       class="btn btn-outline-danger btn-sm w-100">
                        Call Customer Care
                    </a>
                
                    <hr>
                 <div class="contact-card p-3">
    <div class="text-center mb-3">
        <h6 class="fw-semibold mb-1">Need Help With This Package?</h6>
        <p class="small text-muted mb-0">
            Our expert will call you shortly
        </p>
    </div>

    <form action="{{ route('packages.submit') }}" method="POST">
        @csrf

        <!-- Full Name -->
        <div class="form-floating mb-3">
            <input type="text"
                   class="form-control"
                   name="full_name"
                   placeholder="Full Name"
                   required>
            <label>
                <i class="fas fa-user text-danger me-1"></i> Full Name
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
                <i class="fas fa-phone-alt text-danger me-1"></i> Phone Number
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
                <i class="fas fa-envelope text-danger me-1"></i> Email Address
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
                <i class="fas fa-comment-dots text-danger me-1"></i> Message
            </label>
        </div>

        <!-- CTA -->
        <button type="submit"
                class="btn btn-danger w-100 fw-semibold">
            <i class="fas fa-paper-plane me-2"></i>
            Request a Call Back
        </button>

        
    </form>
</div>
</div>
            </div>
        </div>
        <!-- END RIGHT COLUMN -->

    </div>
</div>
@endsection
