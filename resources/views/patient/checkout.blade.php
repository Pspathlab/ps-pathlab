@extends('patient.layouts.app')

@section('title', 'Checkout')

@section('content')
<style>
    .lab-header {
    background: #e9faf6;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.lab-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.lab-logo {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #00bfa6;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}
.card {
    transition: transform .15s ease, box-shadow .15s ease;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(0,0,0,.08);
}
.lab-info .text-muted {
    max-width: 320px;
    line-height: 1.4;
}
</style>
<div class="container py-5">

    <h3 class="fw-bold mb-4">Order Review</h3>
   

    <div class="row g-4">

        <!-- SELECTED TESTS -->
        <div class="col-lg-8">

             <!-- SAMPLE COLLECTION ADDRESS -->
    @php
    $address = $selectedAddress ?? null;
@endphp

<div class="row g-3 mb-4">

    <!-- PATIENT DETAILS -->
    <div class="col-lg-6 col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-person-badge me-1 text-primary"></i>
                    Patient Details
                </h6>

                <div class="row g-2 small">

                    <div class="col-6">
                        <span class="text-muted">Name</span><br>
                        <span class="fw-semibold">{{ $patient->name }}</span>
                    </div>

                    <div class="col-3">
                        <span class="text-muted">Age</span><br>
                        <span class="fw-semibold">
                            {{ $patient->age ?? '-' }} yrs
                        </span>
                    </div>

                    <div class="col-3">
                        <span class="text-muted">Gender</span><br>
                        <span class="fw-semibold text-capitalize">
                            {{ $patient->gender ?? '-' }}
                        </span>
                    </div>

                    <div class="col-6 mt-2">
                        <span class="text-muted">UHID</span><br>
                        <span class="fw-semibold">
                            {{ $patient->uhid ?? 'Not Assigned' }}
                        </span>
                    </div>

                    <div class="col-6 mt-2">
                        <span class="text-muted">Mobile</span><br>
                        <span class="fw-semibold">
                            {{ $patient->mobile }}
                        </span>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- ADDRESS DETAILS -->
    <div class="col-lg-6 col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-geo-alt me-1 text-danger"></i>
                    Address
                </h6>

                @if($address)
                    <p class="mb-1 text-muted">{{ $address['full_address'] }}</p>
                    <p class="mb-0 text-muted">
                        {{ $address['city'] }}, {{ $address['pin_code'] }}
                    </p>
                @else
                    <p class="text-danger">No address selected</p>
                @endif

                </div>
        </div>
    </div>

</div>


            <div class="card shadow-sm">
                <div class="card-body">
                    @php
                        $firstItem = reset($cart);
                    @endphp
                    <div class="lab-header mb-3">
                        <div class="lab-info">
                            <div>
                                <div class="fw-bold">{{ $firstItem['lab_name'] }}</div>
                                @if(!empty($firstItem['lab_address']))
                                    <div class="text-muted small">
                                        <i class="bi bi-geo-alt-fill me-1"></i>
                                        {{ $firstItem['lab_address'] }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- <a href="#" class="link-btn">Edit Lab</a> -->
                    </div>
                    <h6 class="fw-bold mb-3">Lab Tests ({{ count($cart) }})</h6>

                    @foreach($cart as $item)
                        <div class="mb-3 p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between flex-wrap align-items-start">
                                <div>
                                    <div class="fw-semibold">{{ $item['name'] }}</div>

                                    @if(!empty($item['reporting_time']))
                                        <small class="text-muted d-block">
                                            ⏱ Reporting Time: {{ format_reporting_time($item['reporting_time']) }}
                                        </small>
                                    @endif

                                    @if(!empty($item['test_preparation']))
                                        <small class="text-muted d-block">
                                            🧪 Preparation: {{ $item['test_preparation'] }}
                                        </small>
                                    @endif

                                    <div class="mt-2">
                                        <span class="badge bg-success">
                                            Patient: {{ $patient->name }}
                                        </span>
                                    </div>
                                </div>
                                 <div class="mt-1 text-muted small">
                                    🧪 Service:
                                    <b>{{ $item['service_type'] ?? 'N/A' }}</b>
                                </div>

                                <div class="text-muted small">
                                    📅 Date:
                                    <b>{{ \Carbon\Carbon::parse($item['collection_date'])->format('d M Y') }}</b>
                                </div>

                                <div class="text-muted small">
                                    ⏰ Time:
                                    <b>
                                    {{ \Carbon\Carbon::parse($item['collection_time'])->format('h:i A') }}
                                    </b>

                                </div>

                                <div class="fw-bold">₹{{ $item['price'] }}</div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </div>

        <!-- PAYMENT DETAILS -->
        <div class="col-lg-4">
            <!-- PAYMENT OPTIONS -->
<div class="card shadow-sm">
    <div class="card-body">

        <h6 class="fw-bold mb-3">Payment Details</h6>

        <div class="d-flex justify-content-between mb-2">
            <span>MRP Total</span>
            <span>₹{{ number_format($mrpTotal, 2) }}</span>
        </div>
        <div class="d-flex justify-content-between mb-2 text-success">
            <span>Product Discount</span>
            <span>-₹{{ number_format($discount, 2) }}</span>
        </div>
        <div class="d-flex justify-content-between mb-2 text-success">
            <span>Sample Collection Fee</span>
            <span>FREE</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
            <span>Total Payable</span>
            <span>₹{{ number_format($payableTotal, 2) }}</span>
        </div>

        <div class="alert alert-success p-2 mb-3" role="alert">
            You saved a total of ₹{{ number_format($mrpTotal - $payableTotal, 2) }}
        </div>

        <!-- Payment Options -->
        <h6 class="fw-semibold mb-2">Select Payment Option</h6> 
        <div class="d-flex gap-3 mb-3 flex-wrap">
            @if($paymentMode == 'cash' || $paymentMode == 'both')
                <label class="payment-option" for="payOnArrival">
                    <input type="radio" name="payment_option" id="payOnArrival" value="cash" {{ $paymentMode=='cash' ? 'checked' : '' }}>
                    <div class="payment-card text-center">
                        <i class="bi bi-cash-stack fs-2 mb-1"></i>
                        <div>Pay on Arrival</div>
                    </div>
                </label>
            @endif

            @if($paymentMode == 'online' || $paymentMode == 'both')
                <label class="payment-option" for="payNow">
                    <input type="radio" name="payment_option" id="payNow" value="online" {{ $paymentMode=='online' ? 'checked' : '' }}>
                    <div class="payment-card text-center">
                        <i class="bi bi-credit-card fs-2 mb-1"></i>
                        <div>Pay Now</div>
                    </div>
                </label>
            @endif
        </div>

        <!-- Action Buttons -->
        <button type="button" class="btn btn-success w-100 py-2 d-none" id="payNowBtn">
            Make Payment
        </button>

        <button type="button" class="btn btn-primary w-100 py-2 d-none" id="payOnArrivalBtn">
            Confirm Booking
        </button>

    </div>
</div>


        </div>

    </div>

</div>

<style>
    .card {
        border-radius: 16px;
    }
    .badge {
        font-size: 0.8rem;
        padding: 0.35em 0.6em;
    }
.payment-option {
    flex: 1;
    cursor: pointer;
}

.payment-option input {
    display: none;
}

.payment-card {
    border: 2px solid #ddd;
    border-radius: 12px;
    padding: 16px;
    transition: all 0.2s;
    min-width: 130px;
}

.payment-card i {
    color: #00bfa6;
}

.payment-option input:checked + .payment-card {
    border-color: #00bfa6;
    background: #e9faf6;
    box-shadow: 0 4px 12px rgba(0, 191, 166, 0.2);
}

.payment-card:hover {
    border-color: #00bfa6;
    background: #f0fefa;
}

</style>
@endsection

@section('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>



document.addEventListener('DOMContentLoaded', function () {
    const payNowRadio = document.getElementById('payNow');
    const payOnArrivalRadio = document.getElementById('payOnArrival');
    const payNowBtn = document.getElementById('payNowBtn');
    const payOnArrivalBtn = document.getElementById('payOnArrivalBtn');

    function togglePaymentButtons() {
        if (payNowRadio && payNowRadio.checked) {
            payNowBtn.classList.remove('d-none');
            payOnArrivalBtn.classList.add('d-none');
        } else if (payOnArrivalRadio && payOnArrivalRadio.checked) {
            payOnArrivalBtn.classList.remove('d-none');
            payNowBtn.classList.add('d-none');
        }
    }

    // Initial toggle
    togglePaymentButtons();

    // On change of radio
    const radios = document.querySelectorAll('input[name="payment_option"]');
    radios.forEach(radio => {
        radio.addEventListener('change', togglePaymentButtons);
    });

    // Make Payment click (Razorpay)
    payNowBtn.addEventListener('click', function () {
        fetch("{{ route('payment.initiate') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ amount: {{ (int) $payableTotal }} })
        })
        .then(res => res.json())
        .then(data => {
            var options = {
                key: data.key,
                amount: data.amount,
                currency: "INR",
                name: "PS PathLab",
                description: "Lab Test Payment",
                order_id: data.order_id,
                handler: function (response) {
                    fetch("{{ route('payment.success') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = "/booking-success/" + data.appointment_id;
                        } else {
                            alert("Payment saved but booking failed");
                        }
                    });
                },
                prefill: {
                    name: "{{ $patient->name }}",
                    contact: "{{ $patient->mobile }}"
                },
                theme: { color: "#00bfa6" }
            };

            new Razorpay(options).open();
        });
    });

    // Confirm Booking click
    payOnArrivalBtn.addEventListener('click', function () {
        fetch("{{ route('payment.cash') }}", { // <-- update to your route
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ payment_mode: 'cash' })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = "/booking-success/" + data.appointment_id;
            } else {
                alert('Booking failed!');
            }
        });
    });

});

</script>

@endsection