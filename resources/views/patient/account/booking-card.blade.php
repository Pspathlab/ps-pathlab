@php
    $isPast = $isPast ?? false;
@endphp

<div class="booking-card card-soft p-3 mb-3"
     data-patient-id="{{ $booking->patient_id }}">
    {{-- PATIENT NAME --}}
    <div class="d-flex justify-content-between">
        <strong>
            {{ $booking->patient->first_name }}
            {{ $booking->patient->last_name }}
        </strong>
        <span class="badge {{ $isPast ? 'bg-secondary' : 'bg-primary' }}">
            {{ ucfirst($booking->appointment_status) }}
        </span>
    </div>
    {{-- DATE --}}
   @php
    $displayDate = $isPast
        ? $booking->past_date
        : $booking->upcoming_date;
@endphp
<div class="mt-1">
    <small class="text-muted d-block">
        <i class="fa-regular fa-clock me-1 text-primary"></i> Booked on: <strong>{{ $booking->created_at ? $booking->created_at->format('d M Y, h:i A') : '-' }}</strong>
    </small>
    @if($displayDate)
        <small class="text-secondary d-block mt-1">
            <i class="fa-regular fa-calendar-check me-1 text-success"></i> Scheduled for: <strong>{{ $displayDate->format('d M Y, h:i A') }}</strong>
        </small>
    @endif
</div>
{{-- LAB INFO --}}
@if($booking->lab)
    <div class="mt-2 mb-2 small">
        🏥<strong>{{ $booking->lab->name }}</strong>

        <div class="text-muted">
           <i class="bi bi-geo-alt-fill text-primary"></i>  {{ $booking->lab->address ?? $booking->lab->full_address ?? '' }}
        </div>
    </div>
@endif

    <hr>

    {{-- TESTS / PACKAGES --}}
    @foreach($booking->items as $item)
        <div class="small mb-1">
            @if($item->item_type === 'test')
                🧪 {{ $item->resolved_test?->test_name ?? 'Test removed' }}

            @else
                📦 {{ $item->package?->package_name ?? 'Package removed' }}
            @endif
        </div>
        <div class="text-muted small mb-2">
            {{ \Carbon\Carbon::parse($item->preferred_date)->format('d M Y') }}
            • {{ \Carbon\Carbon::parse($item->preferred_time)->format('h:i A') }}
            • {{ ucfirst($item->visit_type) }}            
        </div>
    @endforeach
 <strong>Patient Address:</strong> {{ $booking->patient_address }}
    <hr>
    {{-- FOOTER --}}
    <div class="d-flex justify-content-between align-items-center">
        <strong>Total: ₹{{ number_format($booking->total_price) }}</strong>
        <div class="d-flex gap-2">
            @if($booking->payment_method === 'pay_now')
                @if($booking->payment_status === 'pending' && !$booking->paymentLinkExpired() && $booking->payment_link)
                    <a href="{{ $booking->payment_link }}" target="_blank" class="btn btn-sm btn-success px-3 fw-bold">
                        Pay Now
                    </a>
                @elseif($booking->payment_status === 'failed' || $booking->payment_status === 'expired' || $booking->appointment_status === 'cancelled' || $booking->paymentLinkExpired())
                    <a href="{{ route('patient.booking.rebook-pay', $booking->id) }}" class="btn btn-sm btn-primary px-3 fw-bold">
                        Rebook & Pay Now
                    </a>
                @endif
            @endif

            @if($isPast)
                @if($booking->appointment_status === 'confirmed' || $booking->payment_status === 'paid')
                    <span class="text-muted small">
                        ✔ Booking completed
                    </span>
                @endif
            @endif
        </div>
    </div>
</div>
