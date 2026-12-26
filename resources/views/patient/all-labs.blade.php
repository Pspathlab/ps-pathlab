@extends('patient.layouts.app')

@section('content')
<div class="container py-5">
    <h3 class="mb-4 fw-bold text-center">Our Labs</h3>

    <div class="row g-4">
    @foreach($labs as $lab)
        <div class="col-lg-3 col-md-3 col-6">

            <div class="partner-card text-center p-3 shadow-sm rounded-4 bg-white h-100">

                <a href="{{ route('lab.show', $lab->url) }}" class="text-decoration-none">

                    <div class="partner-img-wrapper d-flex align-items-center justify-content-center mb-2">
                        <img src="{{ asset('storage/'.$lab->logo) }}"
                             class="img-fluid partner-img"
                             alt="{{ $lab->name }}">
                    </div>

                    <p class="fw-semibold text-dark small mt-2 mb-1">
                        {{ $lab->name }}
                    </p>
                    <p class="fw-semibold text-danger small mt-2 mb-1">
                        {{ $lab->location }}
                    </p>
                    
                </a>

                <!-- ACTION ICONS -->
                <div class="lab-actions d-flex justify-content-center gap-3 mt-2">

                    <!-- Call -->
                    <a href="tel:{{ $appSettings->primary_phone ?? 'N/A' }}"
                       class="action-icon call"
                       title="Call Us">
                        <i class="bi bi-telephone-fill"></i>
                    </a>

                    <!-- Enquiry -->
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                       class="action-icon enquiry"
                       title="Enquiry">
                        <i class="bi bi-chat-dots-fill"></i>
                    </a>

                    <!-- WhatsApp -->
                    <a href="https://wa.me/{{ $appSettings->primary_phone }}"
                       target="_blank"
                       class="action-icon whatsapp"
                       title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                </div>

            </div>

        </div>
    @endforeach
</div>

</div>

<style>
.partner-card {
    transition: all 0.3s ease;
    border: 1px solid #f1f1f1;
}

.partner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    border-color: #ddd;
}

.partner-img-wrapper {
    height: 100px;
}

.partner-img {
    max-height: 90px;
    object-fit: contain;
    filter: saturate(120%);
    transition: transform .3s ease;
}

.partner-card:hover .partner-img {
    transform: scale(1.05);
}

.lab-actions {
    font-size: 14px;
}

.action-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    transition: all 0.3s ease;
}

.action-icon.call {
    background: #0d6efd;
}

.action-icon.enquiry {
    background: #6c757d;
}

.action-icon.whatsapp {
    background: #25d366;
}

.action-icon:hover {
    transform: scale(1.15);
    opacity: 0.9;
}

</style>
@endsection
