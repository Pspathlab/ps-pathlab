@extends('patient.layouts.app')

@section('title', 'Verify OTP | PSPATHLAB')

@section('style')
    <link rel="stylesheet" href="{{ asset('css/verifyotp.css') }}?v=2.0">
@endsection

@section('content')
<div class="verifyotp-page">
    <div class="verifyotp-container" style="max-width: 460px; width: 100%; position: relative; z-index: 2;">

        <!-- PENDING CART ITEM CONTEXT CARD -->
        <div id="pendingCartNotice" class="pending-booking-card d-none mb-3">
            <div class="pending-card-top">
                <span class="pending-badge" id="pendingItemTypeBadge">
                    <i class="fa-solid fa-flask"></i> Test Selected
                </span>
                <span class="pending-step-indicator">
                    <span class="step-dot"></span>
                    <span class="step-dot active"></span>
                    Step 2 of 2: Verify OTP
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
                <i class="fa-solid fa-circle-check text-success me-2"></i>
                <span>Entering your code will log you in and open your lab options.</span>
            </div>
        </div>

        <div class="otp-card">

        <div class="text-center mb-3">
            <div class="otp-icon-circle mb-2">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h3 class="title mb-1">Verify OTP</h3>
            <p class="text-muted mb-0 small">
                Enter the 6-digit verification code sent to<br>
                <strong class="text-dark fs-6" id="displayMobile">{{ $mobile ?? session('mobile') ?? session('otp_mobile') ?? old('mobile') }}</strong>
                <a href="{{ route('patient.login') }}" class="text-primary text-decoration-none ms-1 small fw-semibold" title="Change number">
                    <i class="bi bi-pencil-square"></i> Change
                </a>
            </p>
        </div>

        <!-- In-card feedback alerts -->
        <div id="ajaxAlert" class="alert d-none py-2 px-3 mb-3 text-center small rounded-3" role="alert"></div>

        @if(session('success'))
            <div class="alert alert-success py-2 px-3 mb-3 text-center small rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger py-2 px-3 mb-3 text-center small rounded-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('patient.verifyOtp') }}" id="otpForm">
            @csrf

            <input type="hidden" name="mobile" id="mobileInput" value="{{ $mobile ?? session('mobile') ?? session('otp_mobile') ?? old('mobile') }}">
            
            <div class="otp-inputs-wrapper mb-3">
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*" autocomplete="one-time-code" autofocus>
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*">
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*">
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*">
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*">
                <input type="text" inputmode="numeric" class="otp-input" maxlength="1" pattern="[0-9]*">
            </div>

            <!-- Hidden input to store final concatenated OTP -->
            <input type="hidden" name="otp" id="otpFinal">

            @error('otp')
                <div class="alert alert-danger py-2 px-3 mb-3 text-center small rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $message }}
                </div>
            @enderror

            <!-- Countdown Timer Display -->
            <div class="otp-timer-wrapper mb-3">
                <div id="timerContainer" class="otp-timer-box">
                    <i class="bi bi-clock-history me-1" id="timerIcon"></i>
                    <span id="timerLabel">OTP expires in:</span>
                    <strong id="timerCountdown" class="countdown-digits">05:00</strong>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-verify-submit w-100 fw-semibold" id="verifyBtn">
                <span>Verify &amp; Proceed</span>
                <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>
        </form>

        <!-- Resend OTP Section -->
        <div class="resend-wrapper text-center mt-3 pt-2 border-top">
            <div id="resendWaitContainer">
                <span class="text-muted small">
                    Didn't receive code? Resend in <strong id="resendTimerCountdown" class="text-primary">05:00</strong>
                </span>
            </div>
            <div id="resendBtnContainer" style="display: none;">
                <span class="text-muted small d-block mb-2">Didn't receive the OTP?</span>
                <button type="button" id="resendOtpBtn" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-semibold">
                    <i class="bi bi-arrow-clockwise me-1" id="resendIcon"></i>
                    <span id="resendBtnText">Resend OTP</span>
                </button>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('patient.login') }}" class="text-muted text-decoration-none small change-mobile-link">
                <i class="bi bi-arrow-left me-1"></i> Back to Login
            </a>
        </div>

    </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.otp-input');
        const otpFinal = document.getElementById('otpFinal');
        const mobileInput = document.getElementById('mobileInput');
        const timerContainer = document.getElementById('timerContainer');
        const timerIcon = document.getElementById('timerIcon');
        const timerLabel = document.getElementById('timerLabel');
        const timerCountdown = document.getElementById('timerCountdown');
        const resendWaitContainer = document.getElementById('resendWaitContainer');
        const resendTimerCountdown = document.getElementById('resendTimerCountdown');
        const resendBtnContainer = document.getElementById('resendBtnContainer');
        const resendOtpBtn = document.getElementById('resendOtpBtn');
        const resendIcon = document.getElementById('resendIcon');
        const resendBtnText = document.getElementById('resendBtnText');
        const ajaxAlert = document.getElementById('ajaxAlert');

        // Initial countdown seconds passed from backend (defaults to 300 / 5 minutes)
        let totalSeconds = {{ isset($remainingSeconds) ? (int)$remainingSeconds : 300 }};
        let timerInterval = null;

        // Auto-focus first input
        if (inputs.length > 0) {
            inputs[0].focus();
        }

        // Handle input events
        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                // Keep only numeric characters
                input.value = input.value.replace(/[^0-9]/g, '');

                if (input.value.length >= 1) {
                    input.value = input.value.slice(-1);
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
                updateFinalOtp();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace") {
                    if (!input.value && index > 0) {
                        inputs[index - 1].focus();
                        inputs[index - 1].value = '';
                    }
                } else if (e.key === "ArrowLeft" && index > 0) {
                    inputs[index - 1].focus();
                } else if (e.key === "ArrowRight" && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                setTimeout(updateFinalOtp, 10);
            });

            // Support pasting complete 6-digit OTP
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim();
                const cleanDigits = pasteData.replace(/\D/g, '').slice(0, inputs.length);

                if (cleanDigits.length > 0) {
                    cleanDigits.split('').forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                        }
                    });
                    const targetIndex = Math.min(cleanDigits.length, inputs.length - 1);
                    inputs[targetIndex].focus();
                    updateFinalOtp();
                }
            });
        });

        function updateFinalOtp() {
            otpFinal.value = Array.from(inputs).map(i => i.value).join('');
        }

        function formatTime(seconds) {
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            return `${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
        }

        function showMessage(type, message) {
            ajaxAlert.className = `alert alert-${type} py-2 px-3 mb-3 text-center small rounded-3`;
            const icon = type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill';
            ajaxAlert.innerHTML = `<i class="bi bi-${icon} me-1"></i> ${message}`;
            ajaxAlert.classList.remove('d-none');
        }

        function startTimer(seconds) {
            if (timerInterval) {
                clearInterval(timerInterval);
            }

            totalSeconds = seconds;

            function updateUI() {
                if (totalSeconds > 0) {
                    const timeStr = formatTime(totalSeconds);
                    timerCountdown.textContent = timeStr;
                    resendTimerCountdown.textContent = timeStr;

                    // Active styling
                    timerContainer.className = 'otp-timer-box';
                    timerIcon.className = 'bi bi-clock-history me-1';
                    timerLabel.textContent = 'OTP expires in:';
                    timerCountdown.style.display = 'inline';

                    // Warning state when < 60 seconds
                    if (totalSeconds <= 60) {
                        timerContainer.classList.add('timer-warning');
                    }

                    resendWaitContainer.style.display = 'block';
                    resendBtnContainer.style.display = 'none';

                    totalSeconds--;
                } else {
                    // Expired state
                    clearInterval(timerInterval);
                    timerCountdown.textContent = '00:00';
                    resendTimerCountdown.textContent = '00:00';

                    timerContainer.className = 'otp-timer-box timer-expired';
                    timerIcon.className = 'bi bi-exclamation-triangle-fill me-1';
                    timerLabel.textContent = 'OTP has expired. Please request a new code.';
                    timerCountdown.style.display = 'none';

                    resendWaitContainer.style.display = 'none';
                    resendBtnContainer.style.display = 'block';
                }
            }

            updateUI();
            if (totalSeconds > 0) {
                timerInterval = setInterval(updateUI, 1000);
            }
        }

        // Initialize timer
        startTimer(totalSeconds);

        // Resend OTP Click Handler
        if (resendOtpBtn) {
            resendOtpBtn.addEventListener('click', function () {
                const mobile = mobileInput ? mobileInput.value : '';

                if (!mobile) {
                    showMessage('danger', 'Mobile number missing. Please go back to login.');
                    return;
                }

                // Loading state
                resendOtpBtn.disabled = true;
                resendIcon.className = 'spinner-border spinner-border-sm me-1';
                resendBtnText.textContent = 'Sending OTP...';

                fetch("{{ route('patient.resendOtp') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ mobile: mobile })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage('success', data.message || 'A new OTP has been sent successfully.');
                        
                        // Clear input boxes
                        inputs.forEach(input => input.value = '');
                        otpFinal.value = '';
                        inputs[0].focus();

                        // Reset & restart countdown timer (5 minutes = 300s)
                        const remaining = data.remainingSeconds || 300;
                        startTimer(remaining);
                    } else {
                        showMessage('danger', data.message || 'Failed to resend OTP. Please try again.');
                    }
                })
                .catch(err => {
                    showMessage('danger', 'Network error occurred. Please try again.');
                })
                .finally(() => {
                    resendOtpBtn.disabled = false;
                    resendIcon.className = 'bi bi-arrow-clockwise me-1';
                    resendBtnText.textContent = 'Resend OTP';
                });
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

