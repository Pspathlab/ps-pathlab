@extends('patient.layouts.app')

@section('title', 'Patient Login | PSPATHLAB')

@section('style')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v=2.0">
@endsection

@section('content')
<div class="login-page-wrapper">
    <div class="login-container">

        <!-- Toast Notification -->
        @if(session('success'))
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div class="toast align-items-center text-bg-success border-0 show shadow-lg" role="alert">
                <div class="d-flex">
                    <div class="toast-body fw-semibold">
                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger custom-alert mb-4 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
        </div>
        @endif

        <!-- PENDING CART ITEM CONTEXT CARD -->
        <div id="pendingCartNotice" class="pending-booking-card d-none mb-3">
            <div class="pending-card-top">
                <span class="pending-badge" id="pendingItemTypeBadge">
                    <i class="fa-solid fa-flask"></i> Test Selected
                </span>
                <span class="pending-step-indicator">
                    <span class="step-dot active"></span>
                    <span class="step-dot"></span>
                    Step 1 of 2: Login
                </span>
            </div>
            
            <div class="pending-card-content">
                <div class="pending-item-avatar">
                    <i class="fa-solid fa-notes-medical" id="pendingItemIcon"></i>
                </div>
                <div class="pending-item-details">
                    <div class="pending-item-tag">Selected for Booking</div>
                    <h5 class="pending-item-title" id="pendingItemName">Loading test...</h5>
                </div>
            </div>
            
            <div class="pending-card-footer">
                <i class="fa-solid fa-circle-info text-primary me-2"></i>
                <span>After logging in, you will directly proceed to select your preferred lab.</span>
            </div>
        </div>

        <!-- MAIN LOGIN CARD -->
        <div class="login-card">
            
            <!-- Card Header -->
            <div class="text-center login-header">
                <div class="brand-avatar">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="login-title">Patient Login</h3>
                <p class="login-subtitle">
                    Enter your 10-digit mobile number to receive an instant OTP
                </p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('patient.sendOtp') }}" id="loginForm" class="mt-4">
                @csrf

                <div class="form-group mb-4">
                    <label class="input-label" for="mobileInput">
                        Mobile Number <span class="text-danger">*</span>
                    </label>
                    <div class="mobile-input-group @error('mobile') is-invalid @enderror">
                        <span class="country-prefix">
                            <span class="flag-icon">🇮🇳</span> +91
                        </span>
                        <input 
                            type="tel" 
                            id="mobileInput"
                            name="mobile"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            placeholder="Enter 10-digit mobile number"
                            class="mobile-control"
                            value="{{ old('mobile') }}"
                            autocomplete="tel"
                            autofocus
                            required
                        >
                    </div>

                    @error('mobile')
                        <div class="error-feedback mt-2">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn-login-submit" id="sendOtpBtn">
                    <span class="btn-text">Send OTP Code</span>
                    <i class="fa-solid fa-arrow-right btn-icon"></i>
                </button>
            </form>

            <!-- Card Bottom Trust Features -->
            <div class="login-trust-footer">
                <div class="trust-item">
                    <i class="fa-solid fa-circle-check text-success"></i>
                    <span>100% Safe &amp; Secure</span>
                </div>
                <span class="trust-dot">•</span>
                <div class="trust-item">
                    <i class="fa-solid fa-bolt text-warning"></i>
                    <span>Instant Access</span>
                </div>
            </div>

            <div class="login-help-note">
                <span>New to PSPATHLAB? Your profile will be automatically setup after OTP verification.</span>
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toast setup
    var toastEl = document.querySelector('.toast');
    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Input restriction to 10 digits
    const mobileInput = document.getElementById('mobileInput');
    if (mobileInput) {
        mobileInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    }

    // Button loading state on submit
    const loginForm = document.getElementById('loginForm');
    const sendOtpBtn = document.getElementById('sendOtpBtn');
    if (loginForm && sendOtpBtn) {
        loginForm.addEventListener('submit', function() {
            sendOtpBtn.disabled = true;
            sendOtpBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending OTP...';
        });
    }

    // Populate Pending Cart Item context card
    const selectedItemsStr = localStorage.getItem('selected_lab_items');
    const pendingItemStr = localStorage.getItem('pending_cart_item');
    let items = [];

    try {
        if (selectedItemsStr) {
            const parsed = JSON.parse(selectedItemsStr);
            if (Array.isArray(parsed) && parsed.length > 0) items = parsed;
        }
    } catch(e) {}

    if (items.length === 0 && pendingItemStr) {
        try {
            const parsed = JSON.parse(pendingItemStr);
            if (parsed && parsed.name) items = [parsed];
        } catch(e) {}
    }

    if (items.length > 0) {
        const notice = document.getElementById('pendingCartNotice');
        const nameEl = document.getElementById('pendingItemName');
        const typeBadge = document.getElementById('pendingItemTypeBadge');
        const iconEl = document.getElementById('pendingItemIcon');

        if (notice && nameEl) {
            if (items.length === 1) {
                const item = items[0];
                nameEl.textContent = item.name;
                
                if (item.type === 'package') {
                    if (typeBadge) {
                        typeBadge.innerHTML = '<i class="fa-solid fa-box-open me-1"></i> Package Selected';
                        typeBadge.style.backgroundColor = '#dc2626';
                    }
                    if (iconEl) iconEl.className = 'fa-solid fa-boxes-stacked';
                } else {
                    if (typeBadge) {
                        typeBadge.innerHTML = '<i class="fa-solid fa-flask me-1"></i> Test Selected';
                        typeBadge.style.backgroundColor = '#0284c7';
                    }
                    if (iconEl) iconEl.className = 'fa-solid fa-microscope';
                }
            } else {
                nameEl.textContent = items[0].name + ` + ${items.length - 1} more item(s)`;
                if (typeBadge) {
                    typeBadge.innerHTML = `<i class="fa-solid fa-notes-medical me-1"></i> ${items.length} Items Selected`;
                    typeBadge.style.backgroundColor = '#0284c7';
                }
                if (iconEl) iconEl.className = 'fa-solid fa-notes-medical';
            }

            notice.classList.remove('d-none');
        }
    }
});
</script>
@endsection