@extends('patient.layouts.app')

@section('content')

<style>
    .contact-card {
        border-radius: 12px;
        padding: 30px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .contact-header {
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .form-control-custom {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #ced4da;
    }
    .form-control-custom:focus {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0,123,255,0.2);
    }
    .info-card {
        border-radius: 12px;
        background: #f8f9fa;
        padding: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        transition: transform .2s;
    }
    .info-card:hover {
        transform: translateY(-3px);
    }
    .info-icon {
        font-size: 20px;
        color: #007bff;
        margin-bottom: 10px;
    }
    .btn-contact {
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        padding: 12px;
    }
    .icon-contact {
        display: inline-block;
        padding-left: 10px;
    }
</style>

<div class="container my-5">

    <div class="row justify-content-center mb-5">
        <div class="col-lg-7 text-center">
            <h2 class="contact-header">
                <i class="fas fa-headset me-2"></i> Contact Us
            </h2>
            <p class="text-muted">
                We're here to help you. Reach out for any queries or support.
            </p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Left: Contact Form -->
        <div class="col-lg-6">
            <div class="contact-card">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success text-center fw-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-user me-1 text-primary"></i> Full Name
                        </label>
                        <input type="text" name="full_name" class="form-control form-control-custom" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-phone-alt me-1 text-primary"></i> Phone Number
                        </label>
                        <input type="text" name="phone" class="form-control form-control-custom" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-envelope me-1 text-primary"></i> Email Address
                        </label>
                        <input type="email" name="email" class="form-control form-control-custom" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-comment-dots me-1 text-primary"></i> Message
                        </label>
                        <textarea name="message" class="form-control form-control-custom" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-contact w-100">
                        <i class="fas fa-paper-plane me-2"></i> Send Message
                    </button>

                </form>

            </div>
        </div>

        <!-- Right: Contact Info Section -->
        <div class="col-lg-6">

            <div class="info-card mb-4">
                <i class="fas fa-map-marker-alt info-icon"></i>
                <h5 class="fw-bold icon-contact">Our Location</h5>
                <p class="text-muted mb-0">
                    {{ $appSettings->business_address ?? '' }}
                </p>
            </div>

            <div class="info-card mb-4">
                <i class="fas fa-phone-volume info-icon"></i>
                <h5 class="fw-bold icon-contact">Call Us</h5>
                <p class="text-muted mb-0">
                    {{ $appSettings->primary_phone ?? '' }}
            </div>

            <div class="info-card mb-4">
                <i class="fas fa-envelope-open info-icon"></i>
                <h5 class="fw-bold icon-contact">Email Support</h5>
                <p class="text-muted mb-0">
                    {{ $appSettings->website_email ?? '' }}
                </p>
            </div>
        </div>

    </div>
</div>

@endsection

@if(session('success'))
<script>
    Swal.fire({
        icon: "success",
        title: "Message Sent!",
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false,
    });
</script>
@endif
