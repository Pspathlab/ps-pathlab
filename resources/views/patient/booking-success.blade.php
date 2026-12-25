@extends('patient.layouts.app')

@section('title', 'Booking Successful')

@section('content')
<div class="container py-5 text-center">

    <div class="card shadow-sm p-5">
        <h2 class="text-center">🎉</h2>
        <h2 class="text-success text-center fw-bold mb-3"> Appointment Confirmed!</h2>

        <p class="mb-2">
            Order ID:
            <b>{{ $appointment->order_id }}</b>
        </p>

        <p class="mb-4 text-muted">
            Payment Status:
            <span class="badge {{ $appointment->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($appointment->payment_status) }}</span>
        </p>

        @if($appointment->payment_status === 'pending' && $appointment->payment_link)
            <div class="alert alert-info d-inline-block mx-auto mb-4" style="max-width: 500px; border-radius: 12px;">
                <p class="mb-2 fw-semibold">Your booking is confirmed, but the payment is pending.</p>
                <p class="mb-3 small text-muted">You can pay later on arrival at the lab, or you can choose to complete your payment online now using the secure link below:</p>
                <a href="{{ $appointment->payment_link }}" class="btn btn-success px-4 py-2 fw-bold">Pay Online Now</a>
            </div>
        @endif

        <hr>
        <div class="fw-bold fs-5 mt-3">
            Total Amount: ₹{{ number_format($appointment->total_price, 2) }}
        </div>

        <a href="{{ url('/') }}" class="btn btn-success mt-4">
            Go to Home
        </a>
    </div>

</div>
@endsection
