<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    
     <link rel="icon" type="image/png" href="{{ asset('frontend/logo.png') }}" />
    <link rel="shortcut icon" href="{{ asset('frontend/logo.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('frontend/logo.png') }}" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home/style.css') }}?v={{ time() }}">
    <script src="{{ asset('css/home/script.js') }}?v={{ time() }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Caveat:wght@600;700&family=Outfit:wght@500;600;700;800&display=swap">
    @yield('style')
    {{-- CSS files --}}
    {{-- @vite(['resources/css/app.css', 'resources/css/frontend.css']) --}}
</head>
<style>
.announcement-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.55);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    animation: fadeIn 0.4s ease;
}

.announcement-box {
    width: 95%;
    max-width: 540px;
    background: #fff;
    border-radius: 18px;
    padding: 25px;
    position: relative;
    animation: slideUp 0.4s ease;
}

.close-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
}
.announcement-message {
    font-size: 26px;
    color: #fd7e14;
}
.announcement-title {
    font-size: 18px;
    color: #1a9ca6;

}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* --- Right Sticky Floating Contact Widget (WhatsApp & Call) --- */
.floating-contact-widget {
    position: fixed;
    right: 20px;
    bottom: 95px; /* Elevated height from the bottom up */
    z-index: 1040;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.floating-contact-btn {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff !important;
    text-decoration: none !important;
    position: relative;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.floating-contact-btn:hover {
    transform: scale(1.12) translateX(-3px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
}

.floating-contact-btn i {
    font-size: 24px;
    transition: transform 0.2s ease;
}

.floating-contact-btn.btn-whatsapp {
    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
    box-shadow: 0 4px 15px rgba(37, 211, 102, 0.45);
}
.floating-contact-btn.btn-whatsapp:hover {
    box-shadow: 0 8px 25px rgba(37, 211, 102, 0.65);
}

.floating-contact-btn.btn-call {
    background: linear-gradient(135deg, #ff5722 0%, #d84315 100%);
    box-shadow: 0 4px 15px rgba(255, 87, 34, 0.45);
}
.floating-contact-btn.btn-call:hover {
    box-shadow: 0 8px 25px rgba(255, 87, 34, 0.65);
}
.floating-contact-btn.btn-call i {
    font-size: 20px;
}

/* Tooltip on Hover */
.floating-contact-btn .contact-tooltip {
    position: absolute;
    right: 58px;
    background: #0f172a;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transform: translateX(10px);
    transition: all 0.25s ease;
    pointer-events: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    font-family: 'Poppins', sans-serif;
}
.floating-contact-btn .contact-tooltip::after {
    content: '';
    position: absolute;
    top: 50%;
    right: -5px;
    transform: translateY(-50%);
    border-width: 5px 0 5px 5px;
    border-style: solid;
    border-color: transparent transparent transparent #0f172a;
}

.floating-contact-btn:hover .contact-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

@media (max-width: 768px) {
    .floating-contact-widget {
        display: none !important;
    }
}
</style>

<body>
   
    {{-- Include Header --}}
    @include('patient.layouts.header')
    @include('patient.layouts.subheader')
    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Include Footer --}}
    @include('patient.layouts.footer')

    {{-- Right Floating Sticky WhatsApp and Call Widget (Desktop only, hidden on mobile) --}}
    @php
        $rawPhone = $appSettings->primary_phone ?? '9205394886';
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        $waFormatted = (strlen($cleanPhone) === 10) ? '91' . $cleanPhone : $cleanPhone;
    @endphp
    <div class="floating-contact-widget d-none d-md-flex" id="floatingContactWidget">
        <!-- WhatsApp Button -->
        <a href="https://wa.me/{{ $waFormatted }}?text={{ urlencode('Hello PS PathLab, I would like to inquire about test bookings.') }}" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="floating-contact-btn btn-whatsapp" 
           title="Chat on WhatsApp"
           aria-label="Chat on WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
            <span class="contact-tooltip">WhatsApp</span>
        </a>

        <!-- Call Button -->
        <a href="tel:{{ $rawPhone }}" 
           class="floating-contact-btn btn-call" 
           title="Call Us"
           aria-label="Call Us">
            <i class="fa-solid fa-phone"></i>
            <span class="contact-tooltip">Call Now</span>
        </a>
    </div>

    {{-- Floating Selection Bar (hidden on cart and checkout pages) --}}
    @if(!request()->routeIs('cart.index') && !request()->routeIs('checkout'))
        @include('patient.partials.floating-cart-bar')
    @endif
    {{-- JS files --}}
    @vite('resources/js/app.js')
    @yield('scripts')

    @if(!empty($announcement) && $announcement->display_popup)
<div id="announcementPopup" class="announcement-overlay" style="display:none;">
    <div class="announcement-box shadow-lg">

        <!-- Close Button -->
        <button class="close-btn" onclick="closeAnnouncement()">&times;</button>

        <!-- Title -->
        <h4 class="text-danger fw-bold text-center announcement-title">{{ $announcement->title }}</h4>
        <hr>

        <!-- Query Form Mode -->
        @if($announcement->display_query_form)
            <form id="announcementEnquiryForm">
                @csrf

                @if(is_array($announcement->query_form_fields) && in_array('name', $announcement->query_form_fields))
                <input type="text" name="name" id="popupName" class="form-control mb-2" placeholder="Your Name" required>
                @endif

                @if(is_array($announcement->query_form_fields) && in_array('email', $announcement->query_form_fields))
                <input type="email" name="email" id="popupEmail" class="form-control mb-2" placeholder="Your Email">
                @endif

                @if(is_array($announcement->query_form_fields) && in_array('phone', $announcement->query_form_fields))
                <input type="tel" name="phone" id="popupPhone" class="form-control mb-2" placeholder="Your Phone Number" maxlength="15" required>
                @endif

                @if(is_array($announcement->query_form_fields) && in_array('message', $announcement->query_form_fields))
                <textarea name="message" id="popupMessage" class="form-control mb-2" placeholder="Message / Query"></textarea>
                @endif

                <div class="text-center my-3">
                    <button type="submit" class="btn btn-primary w-100" id="popupSubmitBtn">Submit Enquiry</button>
                </div>
            </form>
        @else
            <!-- Link / Custom Content Mode -->
            @if($announcement->display_image && $announcement->announcement_image)
                <div class="text-center mb-3">
                    @if(!empty($announcement->link))
                        <a href="{{ $announcement->link }}" target="_blank">
                            <img src="{{ asset('storage/'.$announcement->announcement_image) }}" 
                                 class="img-fluid rounded" alt="{{ $announcement->title }}">
                        </a>
                    @else
                        <img src="{{ asset('storage/'.$announcement->announcement_image) }}" 
                             class="img-fluid rounded" alt="{{ $announcement->title }}">
                    @endif
                </div>
            @else
                @if($announcement->announcement_message)
                    <p class="text-center text-secondary announcement-message mb-3">{{ $announcement->announcement_message }}</p>
                @endif

                @if(!empty($announcement->button_name) && !empty($announcement->link))
                    <div class="text-center my-3">
                        <a href="{{ $announcement->link }}" target="_blank" class="btn btn-primary w-100 py-2">
                            {{ $announcement->button_name }}
                        </a>
                    </div>
                @endif
            @endif
        @endif

    </div>
</div>
@endif
{{-- 
<!-- Global Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg enquiry-modal">

            <!-- Header -->
            <div class="modal-header border-0 enquiry-header">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-1">
                        Need Help?
                    </h5>
                    <small class="text-white-50">
                        Submit your enquiry & we’ll call you back
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('enquiry.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">

                    <!-- Full Name -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="text" name="name" class="form-control ps-5" placeholder="Full Name" required>
                        <label>Full Name</label>
                        <i class="bi bi-person enquiry-icon"></i>
                    </div>

                    <!-- Phone -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="tel" name="phone" class="form-control ps-5" placeholder="Phone Number" maxlength="10" required>
                        <label>Phone Number</label>
                        <i class="bi bi-telephone enquiry-icon"></i>
                    </div>

                    <!-- Email -->
                    <div class="form-floating mb-3 position-relative">
                        <input type="email" name="email" class="form-control ps-5" placeholder="Email Address">
                        <label>Email Address</label>
                        <i class="bi bi-envelope enquiry-icon"></i>
                    </div>

                    <!-- Message -->
                    <div class="form-floating mb-3">
                        <textarea name="message" class="form-control ps-5" placeholder="Message"></textarea>
                        <label>Your Message</label>
                        <i class="bi bi-chat enquiry-icon"></i>
                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold">
                        Submit Enquiry
                    </button>
                </div>
            </form>

        </div>
    </div>
</div> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const pendingCart = localStorage.getItem("pending_cart_mappings");
            if (pendingCart) {
                @auth('patient')
                    const payload = JSON.parse(pendingCart);
                    localStorage.removeItem("pending_cart_mappings");
                    
                    fetch("{{ route('cart.add') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = "{{ route('cart.index') }}";
                        } else if (data.conflict) {
                            if (confirm(`Your cart already contains items from "${data.existing_lab}". Do you want to clear your cart and select "${data.new_lab}"?`)) {
                                fetch("{{ route('cart.clear') }}", {
                                    method: "POST",
                                    headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
                                }).then(() => {
                                    // Try adding again after clearing
                                    fetch("{{ route('cart.add') }}", {
                                        method: "POST",
                                        headers: {
                                            "Content-Type": "application/json",
                                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                        },
                                        body: JSON.stringify(payload)
                                    }).then(() => window.location.href = "{{ route('cart.index') }}");
                                });
                            }
                        } else {
                            alert('Failed to add item to cart: ' + data.message);
                        }
                    });
                @endauth
            }
        });

        function addToCartGlobal(type, id) {
            if (!id) {
                alert('This item cannot be added directly to the cart.');
                return;
            }
            
            const payload = type === 'test' ? { test_id_only: id } : (type === 'package' ? { package_id_only: id } : { mapping_ids: [id] });
            
            @guest('patient')
                localStorage.setItem("pending_cart_mappings", JSON.stringify(payload));
                localStorage.setItem("intended_url", "{{ route('cart.index') }}");
                window.location.href = "{{ route('patient.login') }}";
            @else
                fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = "{{ route('cart.index') }}";
                    } else if (data.conflict) {
                        if (confirm(`Your cart already contains items from "${data.existing_lab}". Do you want to clear your cart and select "${data.new_lab}"?`)) {
                            fetch("{{ route('cart.clear') }}", {
                                method: "POST",
                                headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }
                            }).then(() => {
                                addToCartGlobal(type, id);
                            });
                        }
                    } else {
                        alert('Failed to add item to cart: ' + data.message);
                    }
                });
            @endguest
        }

        function closeAnnouncement() {
            const popup = document.getElementById('announcementPopup');
            if (popup) {
                popup.style.display = 'none';
                sessionStorage.setItem('announcement_popup_closed', 'true');
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const popup = document.getElementById('announcementPopup');
            if (popup && !sessionStorage.getItem('announcement_popup_closed')) {
                setTimeout(function() {
                    popup.style.display = 'flex';
                }, 800);
            }

            const enquiryForm = document.getElementById('announcementEnquiryForm');
            if (enquiryForm) {
                enquiryForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const submitBtn = document.getElementById('popupSubmitBtn');
                    const origText = submitBtn ? submitBtn.innerText : 'Submit';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerText = 'Submitting...';
                    }

                    const formData = new FormData(enquiryForm);
                    fetch("{{ route('callcenter.enquiry.store') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Accept": "application/json"
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message || 'Your enquiry has been submitted successfully!');
                        enquiryForm.reset();
                        closeAnnouncement();
                    })
                    .catch(err => {
                        alert('Something went wrong. Please try again.');
                    })
                    .finally(() => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerText = origText;
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>
