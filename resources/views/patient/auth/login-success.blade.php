@extends('patient.layouts.app')

@section('content')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const intendedUrl = localStorage.getItem("intended_url");

    if (intendedUrl) {
        localStorage.removeItem("intended_url");
    }

    // Clean up temporary single item context placeholder
    localStorage.removeItem("pending_cart_item");

    // We do NOT auto-assign any lab or call cart.add here.
    // The user's chosen tests/packages remain in selected_lab_items in localStorage.
    // The user can continue browsing, add more items, and then click "Choose Lab" to open the lab selection screen.

    let redirectTo = intendedUrl && intendedUrl !== 'null' && intendedUrl !== 'undefined'
        ? intendedUrl
        : "{{ route('patient.dashboard') }}";

    // Prevent redirect loop if intended_url was login or verify-otp
    if (redirectTo.includes('/login') || redirectTo.includes('/verify-otp')) {
        redirectTo = "{{ route('patient.dashboard') }}";
    }

    window.location.href = redirectTo;
});
</script>

<div class="container py-5 text-center">
    <div class="spinner-border text-primary mb-3" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <h4 class="fw-bold">Logging you in...</h4>
    <p class="text-muted small">Please wait a moment while we redirect you.</p>
</div>
@endsection

