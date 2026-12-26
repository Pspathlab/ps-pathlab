@extends('patient.layouts.app')
@section('title', 'Tests of ' . $lab->name)

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="my-2 text-dark fw-bold">
            Tests at <span class="text-primary fw-bold">{{ $lab->name }}</span> 
        </h2>
        <a href="{{ route('tests.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to All Tests
        </a>
    </div>

    @if($tests->count())
        <div class="row g-4">
            @foreach($tests->filter() as $test)
                @php
                    $mapping = $test->labTestMappings->first();
                @endphp
            
                @if(!$mapping)
                    @continue
                @endif

                @php
                    $cartKey = collect(session('cart', []))->search(fn($i) => ($i['type'] ?? '') === 'test' && ($i['test_id'] ?? '') == $test->id);
                @endphp

                <div class="col-lg-4 col-md-6 col-sm-12 d-flex">
                    <div class="card pkg-card text-start shadow-sm border-1 w-100 d-flex flex-column" style="border-radius: 12px; transition: all 0.3s ease;">

                        <div class="card-header bg-white border-0 pb-0 pt-3">
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 17px; line-height: 1.4;">
                                <a href="{{ route('test.show', $test->id) }}" class="text-decoration-none text-dark fw-bold" title="Click to view details">
                                    {{ $test->test_name }}
                                </a>
                            </h5>
                            <hr class="mt-0 mb-3">
                        </div>

                        <div class="card-body d-flex flex-column flex-grow-1 pt-0">

                            <p class="text-primary mb-3 fw-semibold" style="font-size: 14px;">
                                <i class="fa fa-flask me-1"></i> Includes : {{ is_array($test->including_parameter) ? count($test->including_parameter) : 1 }} Parameters
                            </p>

                            @if($mapping->reporting_time)
                                <p class="text-muted mb-3 small">
                                    <i class="fa fa-clock me-1"></i> Report in: <strong>{{ format_reporting_time($mapping->reporting_time) }}</strong>
                                </p>
                            @endif

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mt-auto pt-3 border-top gap-2 price-section">
                                <div>
                                    @if($mapping->mrp_price && $mapping->mrp_price > $mapping->offer_price)
                                        <small class="text-muted d-block text-decoration-line-through me-2 me-sm-0" style="font-size: 11px;">
                                            ₹{{ number_format($mapping->mrp_price) }}
                                        </small>
                                    @endif
                                    <span class="fw-bold text-primary fs-5">
                                        ₹{{ number_format($mapping->offer_price) }}
                                    </span>
                                </div>

                                <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
                                    <a class="btn btn-sm btn-outline-primary flex-fill flex-sm-grow-0 text-nowrap" href="{{ route('test.show', $test->id) }}">
                                        View Detail
                                    </a>

                                    @if($cartKey)
                                        <a href="{{ route('cart.remove', $cartKey) }}" class="btn btn-sm btn-danger text-white text-decoration-none flex-fill flex-sm-grow-0 text-nowrap">
                                            <i class="fa-solid fa-trash me-1"></i> Remove
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success text-white fw-semibold flex-fill flex-sm-grow-0 text-nowrap"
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
    @else
        <div class="text-center py-5">
            <i class="fa fa-flask fa-3x text-muted mb-3"></i>
            <p class="text-center text-muted fs-5">No tests found for this lab.</p>
            <a href="{{ route('tests.index') }}" class="btn btn-primary mt-2">Browse All Tests</a>
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('tests.index') }}" class="btn btn-outline-secondary">← Back to Tests</a>
    </div>

</div>
@endsection
