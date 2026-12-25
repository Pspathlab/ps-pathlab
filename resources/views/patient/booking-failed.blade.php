@extends('patient.layouts.app')

@section('title', 'Booking Failed / Expired')

@section('content')
<div class="container py-5 text-center">

    <div class="card shadow-sm p-5 border-danger" style="border-width: 2px; max-width: 600px; margin: 0 auto; border-radius: 16px;">
        <h2 class="text-center" style="font-size: 3rem; margin-bottom: 1rem;">❌</h2>
        <h2 class="text-danger text-center fw-bold mb-3"> Payment Failed / Link Expired</h2>

        <p class="mb-2">
            Appointment ID:
            <b>{{ $appointment->id }}</b>
        </p>

        <p class="mb-4 text-muted">
            Payment Status:
            <span class="badge bg-danger">{{ ucfirst($appointment->payment_status) }}</span>
        </p>

        <p class="text-muted mb-4">
            Your payment link has either expired after 30 minutes, failed, or was cancelled. If you still wish to schedule these services, please book a new appointment.
        </p>

        <hr>
        <div class="fw-bold fs-5 mt-3 text-danger">
            Total Amount: ₹{{ number_format($appointment->total_price, 2) }}
        </div>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="{{ url('/lab-tests') }}" class="btn btn-danger px-4">
                Book Again
            </a>
            <a href="{{ url('/') }}" class="btn btn-secondary px-4">
                Go to Home
            </a>
        </div>
    </div>

</div>
@endsection
