<header>
    <div class="header-top">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- Desktop Header Top Bar (Visible on md and up) -->
            <div class="left d-none d-md-flex align-items-center">
                <a href="tel:{{ $appSettings->primary_phone ?? '1800-123-4567' }}" class="text-decoration-none">
                    <i class="fa-solid fa-phone me-1"></i>
                    {{ $appSettings->primary_phone ?? '1800-123-4567' }}
                </a>
                <div class="location" data-bs-toggle="modal" data-bs-target="#locationModal" style="cursor:pointer;" title="Change Location">
                    <i class="fa-solid fa-location-dot"></i>
                    <span class="headerCityName" id="headerCityName">Delhi</span>
                    <i class="fa-solid fa-chevron-down ms-1"></i>
                </div>
            </div>

            <div class="right d-none d-md-flex align-items-center">
                @auth('patient')
                    <a href="{{ route('patient.account') }}#tracking" class="text-decoration-none">
                        <i class="fa-solid fa-truck-fast me-1"></i> Track Appointment
                    </a>
                @else
                    <a href="{{ route('patient.login') }}" class="text-decoration-none">
                        <i class="fa-solid fa-truck-fast me-1"></i> Track Appointment
                    </a>
                @endauth
                <a href="#" data-bs-toggle="modal" data-bs-target="#uploadPrescriptionModal" class="text-decoration-none">
                    <i class="fa-solid fa-file-medical me-1"></i> Upload Prescription
                </a>
            </div>

            <!-- Mobile Header Top Bar (Visible on mobile screens < 768px): Left Location, Right Upload Prescription -->
            <div class="header-top-mobile d-flex d-md-none justify-content-between align-items-center w-100">
                <!-- Left: Location -->
                <div class="mobile-header-location" data-bs-toggle="modal" data-bs-target="#locationModal" role="button" title="Select Location">
                    <i class="fa-solid fa-location-dot location-icon"></i>
                    <span class="headerCityName fw-semibold">Delhi</span>
                    <i class="fa-solid fa-chevron-down chevron-icon"></i>
                </div>

                <!-- Right: Upload Prescription -->
                <a href="#" class="mobile-header-upload-btn" data-bs-toggle="modal" data-bs-target="#uploadPrescriptionModal" role="button" title="Upload Prescription">
                    <i class="fa-solid fa-file-medical upload-icon"></i>
                    <span>Upload Prescription</span>
                </a>
            </div>
        </div>
    </div>

    <style>
    .site-navbar {
        background: #ffffff !important;
        border-bottom: 1px solid #edf2f7;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        position: relative;
        z-index: 999;
    }

    .nav-link-item {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.2s ease;
        display: inline-block;
    }
    .nav-link-item:hover,
    .nav-link-item.active {
        color: #0076ce !important;
        background: rgba(0, 118, 206, 0.06);
    }

    .cart-icon-btn {
        color: #002d51;
        font-size: 20px;
        transition: transform 0.2s ease, color 0.2s ease;
        display: flex;
        align-items: center;
        text-decoration: none;
    }
    .cart-icon-btn:hover {
        color: #0076ce !important;
        transform: scale(1.08);
    }

    /* Mobile Sidebar Drawer - Modern Light & Crisp Theme */
    .mobile-sidebar-drawer {
        max-width: 320px;
        width: 85%;
        background-color: #ffffff !important;
        color: #1e293b !important;
        box-shadow: 10px 0 35px rgba(0, 0, 0, 0.15) !important;
        z-index: 10600 !important;
    }
    .mobile-sidebar-drawer .offcanvas-header {
        background-color: #ffffff !important;
        border-color: #f1f5f9 !important;
    }
    .mobile-sidebar-drawer .menu-link {
        color: #1e293b !important;
        font-size: 14.5px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .mobile-sidebar-drawer .menu-link:hover,
    .mobile-sidebar-drawer .menu-link:active {
        background-color: #f0f7ff !important;
        color: #0076ce !important;
        padding-left: 22px !important;
    }
    .mobile-sidebar-drawer .sidebar-highlight-item .menu-link:hover {
        background-color: #e0f2fe !important;
    }

    /* Offcanvas Backdrop - solid dark glass that covers sticky header cleanly */
    .offcanvas-backdrop {
        z-index: 10550 !important;
        background-color: #091e3a !important;
    }
    .offcanvas-backdrop.show {
        opacity: 0.7 !important;
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
    }

    .mobile-nav-location {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 4px 10px;
        color: #002d51;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .mobile-nav-location:hover {
        background: #e2e8f0;
        color: #0076ce;
    }

    /* Mobile Header & Subheader compact sticky responsiveness */
    @media (max-width: 991.98px) {
        header {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .header-top {
            padding: 8px 0;
        }
        .site-navbar {
            box-shadow: none;
            border-bottom: 1px solid #edf2f7;
        }
    }

    /* Completely hide mobile sidebar drawer, backdrop & bottom nav on desktop screens (>= 992px) */
    @media (min-width: 992px) {
        .mobile-sidebar-drawer,
        .mobile-sidebar-drawer.offcanvas,
        .offcanvas.mobile-sidebar-drawer,
        .offcanvas-backdrop,
        .mobile-bottom-nav {
            display: none !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
    }
    </style>

    <nav class="navbar site-navbar py-2">
        <!-- Mobile Header Bar (Screen < 992px) -->
        <div class="container-fluid d-flex d-lg-none justify-content-between align-items-center px-3 py-1">
            <!-- Brand Logo (Left Corner) -->
            <a href="{{ route('patient.dashboard') }}" class="d-flex align-items-center">
                <img src="{{ $branding?->site_logo ? asset('storage/' . $branding->site_logo) : asset('frontend/logo.png') }}"
                    alt="PS Pathlab" style="max-height: 42px; width: auto; object-fit: contain;">
            </a>

            <!-- Right Actions: Cart & Hamburger Menu Button -->
            <div class="d-flex align-items-center gap-2">
                <!-- Cart with Badge (Dropdown) -->
                @auth('patient')
                    <div class="dropdown d-inline-block">
                        <a href="#" class="cart-icon-btn dropdown-toggle position-relative p-2" data-bs-toggle="dropdown" aria-expanded="false" title="View Cart" style="color: #002d51;">
                            <i class="fa-solid fa-cart-shopping fa-lg"></i>
                            <span class="cartCountBadge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 9.5px; padding: 2px 6px;">
                                {{ count(session('cart', [])) }}
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg p-3 border-0" style="width: 290px; z-index: 1050; border-radius: 14px; margin-top: 10px;">
                            <h6 class="border-bottom pb-2 mb-2 fw-bold text-dark">Cart Items</h6>
                            @php $cartItems = session('cart', []); @endphp
                            @if(count($cartItems) > 0)
                                <div style="max-height: 200px; overflow-y: auto;">
                                @foreach($cartItems as $item)
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                        <div class="text-truncate pe-2" style="width: 100%;">
                                            <small class="fw-bold d-block text-truncate text-dark">{{ $item['name'] }}</small>
                                            <small class="text-primary fw-bold">₹{{ $item['price'] }}</small>
                                        </div>
                                    </div>
                                @endforeach
                                </div>
                                <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm w-100 mt-2 rounded-pill fw-semibold">View Cart</a>
                            @else
                                <div class="text-center text-muted small py-2">Your cart is empty.</div>
                            @endif
                        </div>
                    </div>
                @endauth

                <!-- Hamburger Menu Button -->
                <button class="btn border-0 p-1 ms-1 d-flex align-items-center justify-content-center" style="color: #002d51; font-size: 1.25rem;" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Open Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Desktop Header Bar (Screen >= 992px) -->
        <div class="container d-none d-lg-flex justify-content-between align-items-center">
            <div class="logo">
                <a href="{{ route('patient.dashboard') }}">
                    <img src="{{ $branding?->site_logo ? asset('storage/' . $branding->site_logo) : asset('frontend/logo.png') }}"
                        alt="PS Pathlab" style="max-height: 48px; width: auto; object-fit: contain;">
                </a>
            </div>
            <ul class="d-flex align-items-center mb-0 gap-3 list-unstyled">
                <li><a href="{{ route('patient.dashboard') }}" class="nav-link-item {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('tests.index') }}" class="nav-link-item {{ request()->routeIs('tests.*') && !request()->has('department') ? 'active' : '' }}">Lab Test</a></li>
                <li><a href="{{ route('packages.index') }}" class="nav-link-item {{ request()->routeIs('packages.*') ? 'active' : '' }}">Packages</a></li>
                <li><a href="{{ route('tests.index', ['department' => [1]]) }}" class="nav-link-item">MRI-CT &amp; Scans</a></li>
                <li><a href="{{ route('about-us') }}" class="nav-link-item {{ request()->routeIs('about-us') ? 'active' : '' }}">About Us</a></li>
                <li><a href="{{ route('blog-index') }}" class="nav-link-item {{ request()->routeIs('blog-index') ? 'active' : '' }}">Blogs</a></li>
            </ul>
            <div class="nav-right d-flex align-items-center gap-3">
                @auth('patient')
                     <div class="dropdown d-inline-block">
                         <a href="#" class="cart-icon-btn dropdown-toggle position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="View Cart">
                             <i class="fa-solid fa-cart-shopping fa-lg"></i>
                             <span class="cartCountBadge badge bg-danger position-absolute top-0 start-100 translate-middle" style="font-size: 9.5px; padding: 2px 5px;">{{ count(session('cart', [])) }}</span>
                         </a>
                         <div class="dropdown-menu dropdown-menu-end shadow-lg p-3 border-0" style="width: 290px; z-index: 1050; border-radius: 14px;">
                             <h6 class="border-bottom pb-2 mb-2 fw-bold text-dark">Cart Items</h6>
                             @php $cartItems = session('cart', []); @endphp
                             @if(count($cartItems) > 0)
                                 <div style="max-height: 200px; overflow-y: auto;">
                                 @foreach($cartItems as $item)
                                     <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                         <div class="text-truncate pe-2" style="width: 100%;">
                                             <small class="fw-bold d-block text-truncate text-dark">{{ $item['name'] }}</small>
                                             <small class="text-primary fw-bold">₹{{ $item['price'] }}</small>
                                         </div>
                                     </div>
                                 @endforeach
                                 </div>
                                 <a href="{{ route('cart.index') }}" class="btn btn-primary btn-sm w-100 mt-2 rounded-pill fw-semibold">View Cart</a>
                             @else
                                 <div class="text-center text-muted small py-2">Your cart is empty.</div>
                             @endif
                         </div>
                     </div>
                 @endauth
                @guest('patient')
                    <a href="{{ route('patient.login') }}" style="text-decoration:none;">
                        <button type="button" class="btn btn-primary fw-bold btn-sm px-4 py-2 rounded-pill shadow-xs"><i class="fa-regular fa-user me-1"></i> Login</button>
                    </a>
                @endguest
                @auth('patient')
                <li class="desktop-account list-unstyled position-relative d-none d-md-inline-block">
                    <a class="account-toggle d-flex justify-content-between align-items-center text-decoration-none fw-semibold px-3 py-2 rounded-pill"
                        style="color: #002d51; background: #f8fafc; border: 1px solid #e2e8f0;"
                        data-bs-toggle="collapse"
                        href="#desktopAccountDropdown"
                        role="button"
                        aria-expanded="false"
                        aria-controls="desktopAccountDropdown">
                        <span>
                            <i class="fa fa-user-check me-2 text-primary"></i>
                            {{ auth('patient')->user()->name }}
                        </span>
                        <i class="fa fa-chevron-down account-arrow ms-2" style="font-size: 11px;"></i>
                    </a>

                    <div class="collapse desktop-dropdown shadow-lg border-0" id="desktopAccountDropdown" style="border-radius: 14px;">
                        <a href="{{ route('patient.account') }}#profile" class="account-item">
                            <i class="fa fa-user-circle me-2 text-primary"></i> Profile
                        </a>
                        <a href="{{ route('patient.account') }}" class="account-item">
                            <i class="fa fa-user-cog me-2 text-primary"></i> My Account
                        </a>
                        <a href="{{ route('patient.account') }}#tracking" class="account-item">
                            <i class="fa-solid fa-truck-fast me-2 text-primary"></i> Track Appointment
                        </a>
                        <form method="POST" action="{{ route('patient.logout') }}" onsubmit="localStorage.removeItem('selectedCity'); sessionStorage.removeItem('city_popup_shown');">
                            @csrf
                            <button class="account-item logout-btn" type="submit">
                                <i class="fa fa-sign-out-alt me-2 text-danger"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
                @endauth
            </div>
        </div>
    </nav>
</header>

    <!-- Mobile Offcanvas Drawer Menu (Hidden on Desktop >= 992px) -->
    <div class="offcanvas offcanvas-start mobile-sidebar-drawer bg-white text-dark d-lg-none" tabindex="-1" id="mobileMenu" style="background-color: #ffffff !important;">
        <div class="offcanvas-header border-bottom d-flex justify-content-between align-items-center py-3 px-4 bg-white" style="border-color: #f1f5f9 !important;">
            <a href="{{ route('patient.dashboard') }}" class="navbar-brand">
                <img src="{{ $branding?->site_logo ? asset('storage/' . $branding->site_logo) : asset('frontend/logo.png') }}"
                    alt="PS Pathlab" height="46" class="img-fluid" style="max-height: 46px; width: auto; object-fit: contain;">
            </a>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-0 d-flex flex-column justify-content-between bg-white">
            <ul class="list-unstyled m-0 flex-grow-1">
                @auth('patient')
                    <!-- Logged in Patient Banner -->
                    <li class="p-3 mx-3 my-2 rounded-3 border" style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-color: #bae6fd !important;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="user-avatar rounded-circle text-white d-flex align-items-center justify-content-center fw-bold shadow-xs" style="width: 42px; height: 42px; font-size: 17px; background-color: #0076ce !important;">
                                {{ strtoupper(substr(preg_replace('/^(mr\.?|mrs\.?|ms\.?|dr\.?)\s+/i', '', auth('patient')->user()->name), 0, 1)) }}
                            </div>
                            <div class="text-truncate">
                                <h6 class="mb-0 fw-bold text-truncate" style="font-size: 15px; color: #002d51 !important;">{{ auth('patient')->user()->name }}</h6>
                                <small class="text-muted" style="font-size: 12px;">{{ auth('patient')->user()->phone ?? 'Patient' }}</small>
                            </div>
                        </div>
                    </li>
                @endauth

                <li>
                    <a href="{{ route('patient.dashboard') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-home me-3 text-primary" style="width: 20px; font-size: 16px;"></i>
                        <span>Home</span>
                    </a>
                </li>

                <!-- Track Order in Mobile Sidebar Menu -->
                <li class="sidebar-highlight-item">
                    @auth('patient')
                        <a href="{{ route('patient.account') }}#tracking"
                            class="menu-link d-flex align-items-center justify-content-between py-3 px-4 border-bottom text-decoration-none"
                            style="border-color: #f1f5f9 !important; background: #f0f9ff; color: #0284c7; font-weight: 600;">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-truck-fast me-3" style="width: 20px; font-size: 16px; color: #0284c7;"></i>
                                <span>Track Appointment</span>
                            </div>
                            <span class="badge rounded-pill px-2.5 py-1" style="font-size: 11px; background: #e0f2fe; color: #0369a1;">Status</span>
                        </a>
                    @else
                        <a href="{{ route('patient.login') }}"
                            class="menu-link d-flex align-items-center justify-content-between py-3 px-4 border-bottom text-decoration-none"
                            style="border-color: #f1f5f9 !important; background: #f0f9ff; color: #0284c7; font-weight: 600;">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-truck-fast me-3" style="width: 20px; font-size: 16px; color: #0284c7;"></i>
                                <span>Track Appointment</span>
                            </div>
                            <span class="badge rounded-pill px-2.5 py-1" style="font-size: 11px; background: #e0f2fe; color: #0369a1;">Live</span>
                        </a>
                    @endauth
                </li>

                <!-- Upload Prescription Quick Link -->
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#uploadPrescriptionModal" data-bs-dismiss="offcanvas"
                        class="menu-link d-flex align-items-center justify-content-between py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-file-medical me-3 text-warning" style="width: 20px; font-size: 16px;"></i>
                            <span>Upload Prescription</span>
                        </div>
                        <i class="fa-solid fa-cloud-arrow-up text-muted small"></i>
                    </a>
                </li>

                <!-- Select Location Quick Link -->
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#locationModal" data-bs-dismiss="offcanvas"
                        class="menu-link d-flex align-items-center justify-content-between py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-location-dot me-3 text-danger" style="width: 20px; font-size: 16px;"></i>
                            <span>Select Location</span>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1 text-truncate" style="max-width: 100px; font-size: 11px;">
                            <span class="headerCityName">Delhi</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('packages.index') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-heartbeat me-3 text-danger" style="width: 20px; font-size: 16px;"></i>
                        <span>Health Packages</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('tests.index') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-vials me-3 text-info" style="width: 20px; font-size: 16px;"></i>
                        <span>Lab Tests</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('tests.index', ['department' => [1]]) }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa-solid fa-x-ray me-3 text-primary" style="width: 20px; font-size: 16px;"></i>
                        <span>MRI-CT and Health Scan</span>
                    </a>
                </li>
                @auth('patient')
                <li>
                    <a href="{{ route('cart.index') }}"
                        class="menu-link d-flex align-items-center justify-content-between py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-cart-shopping me-3 text-success" style="width: 20px; font-size: 16px;"></i>
                            <span>My Cart</span>
                        </div>
                        <span class="badge bg-primary rounded-pill cartCountBadge">{{ count(session('cart', [])) }}</span>
                    </a>
                </li>
                @endauth
                <li>
                    <a href="{{ route('about-us') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-info-circle me-3 text-secondary" style="width: 20px; font-size: 16px;"></i>
                        <span>About Us</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('blog-index') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-blog me-3 text-secondary" style="width: 20px; font-size: 16px;"></i>
                        <span>Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                        class="menu-link d-flex align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 500; font-size: 14.5px; color: #1e293b;">
                        <i class="fa fa-envelope me-3 text-secondary" style="width: 20px; font-size: 16px;"></i>
                        <span>Contact Us</span>
                    </a>
                </li>

                @guest('patient')
                    <li class="p-3">
                        <a href="{{ route('patient.login') }}"
                            class="btn btn-primary w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-semibold rounded-pill shadow-xs" style="background: linear-gradient(135deg, #0076ce 0%, #00569e 100%); border: none;">
                            <i class="fa fa-sign-in-alt"></i> Login / Register
                        </a>
                    </li>
                @endguest

                @auth('patient')
                    <li>
                        <a class="menu-link d-flex justify-content-between align-items-center py-3 px-4 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important; font-weight: 600; color: #002d51;"
                            data-bs-toggle="collapse" href="#mobileAccountDropdown" role="button" aria-expanded="false"
                            aria-controls="mobileAccountDropdown">
                            <span><i class="fa fa-user me-3 text-primary" style="width: 20px; font-size: 16px;"></i> My Account</span>
                            <i class="fa fa-chevron-down" style="font-size: 11px; opacity: 0.7;"></i>
                        </a>
                        <div class="collapse" id="mobileAccountDropdown">
                            <ul class="list-unstyled mb-0 bg-light border-bottom" style="border-color: #f1f5f9 !important;">
                                <li>
                                    <a href="{{ route('patient.account') }}#profile"
                                        class="menu-link text-dark d-block py-2.5 px-5 border-bottom text-decoration-none small" style="border-color: #e2e8f0 !important;">
                                        <i class="fa fa-user-circle me-2 text-primary"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.account') }}#bookings"
                                        class="menu-link text-dark d-block py-2.5 px-5 border-bottom text-decoration-none small" style="border-color: #e2e8f0 !important;">
                                        <i class="fa fa-calendar-check me-2 text-info"></i> My Bookings
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.account') }}#reports"
                                        class="menu-link text-dark d-block py-2.5 px-5 border-bottom text-decoration-none small" style="border-color: #e2e8f0 !important;">
                                        <i class="fa fa-file-medical me-2 text-warning"></i> My Reports
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.account') }}#tracking"
                                        class="menu-link text-dark d-block py-2.5 px-5 border-bottom text-decoration-none small" style="border-color: #e2e8f0 !important;">
                                        <i class="fa fa-truck-fast me-2 text-success"></i> Booking Tracking
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('patient.logout') }}" method="POST" onsubmit="localStorage.removeItem('selectedCity'); sessionStorage.removeItem('city_popup_shown');">
                                        @csrf
                                        <button
                                            class="btn btn-link text-danger text-decoration-none w-100 text-start py-2.5 px-5 small border-0 fw-semibold"
                                            type="submit">
                                            <i class="fa fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endauth
            </ul>

            <!-- Mobile Drawer Footer with Contact/Helpline -->
            <div class="p-3 border-top bg-light mt-auto" style="border-color: #e2e8f0 !important;">
                <div class="d-flex justify-content-around align-items-center gap-2">
                    <a href="tel:{{ $appSettings->primary_phone ?? '1800-123-4567' }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1.5 rounded-pill px-3 py-1.5 flex-grow-1 justify-content-center fw-semibold">
                        <i class="fas fa-phone-alt"></i> Call Support
                    </a>
                    @php
                        $waNum = !empty($appSettings->primary_phone) ? preg_replace('/[^0-9]/', '', $appSettings->primary_phone) : '1234567890';
                    @endphp
                    <a href="https://wa.me/{{ $waNum }}" target="_blank" class="btn btn-sm btn-success d-flex align-items-center gap-1.5 rounded-pill px-3 py-1.5 flex-grow-1 justify-content-center fw-semibold" style="background-color: #25D366; border-color: #25D366;">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

<!-- Modals for Location and Upload Prescription -->
<div class="modal fade" id="locationModal" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title fw-bold text-primary">📍 Select Your Location</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-4 pb-2 pt-2">
                <div class="input-group rounded-pill shadow-sm" style="overflow: hidden; border: 1px solid #e2e8f0;">
                    <span class="input-group-text bg-white border-0"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0" placeholder="Search your city..."
                        id="popupLocationSearch">
                </div>
            </div>
            <div class="modal-body pt-2" style="max-height: 400px; overflow-y: auto;">
                <div class="row g-3" id="popupLocationList">
                    @if(isset($cities) && count($cities) > 0)
                        @foreach ($cities as $city)
                            <div class="col-6 col-md-4 city-popup-item" data-name="{{ $city->name }}"
                                data-url="{{ $city->url }}" style="cursor:pointer;" data-bs-dismiss="modal">
                                <div class="city-box p-3 text-center border rounded-4 shadow-sm h-100 transition-all hover-shadow">
                                    <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="city"
                                        width="36" class="mb-2 opacity-75">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $city->name }}</h6>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center text-muted py-4">
                            No cities configured. Default city is Delhi.
                        </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <small class="text-muted">Showing {{ isset($cities) ? count($cities) : 0 }} available locations</small>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="uploadPrescriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-semibold"><i class="bi bi-upload me-2"></i> Upload Prescription</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('patient-documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted mb-4">Upload your prescription and our medical team will assist you with test booking and consultation.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-person me-1 text-primary"></i>
                                Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg"
                                placeholder="Enter your full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-envelope me-1 text-primary"></i>
                                Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg"
                                placeholder="Enter email address" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-telephone me-1 text-primary"></i>
                                Mobile Number</label>
                            <input type="text" name="phone" class="form-control form-control-lg" maxlength="10"
                                inputmode="numeric" placeholder="10-digit mobile number"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i
                                    class="bi bi-clipboard-pulse me-1 text-primary"></i> Service Type</label>
                            <select name="service_type" class="form-select form-select-lg" required>
                                <option value="">Select Service</option>
                                <option value="Lab Test">Lab Test</option>
                                <option value="Medicine">Medicine</option>
                                <option value="Home Care">Home Care</option>
                                <option value="In Clinic Appointment">In Clinic Appointment</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold"><i
                                    class="bi bi-file-earmark-medical me-1 text-primary"></i> Upload
                                Prescription</label>
                            <input type="file" name="file" class="form-control form-control-lg" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Accepted formats: PDF, JPG, PNG (Max 5MB)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i
                            class="bi bi-cloud-upload me-2"></i> Submit Prescription</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Request Callback Modal -->
<div class="modal fade" id="callbackModal" tabindex="-1" aria-labelledby="callbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #0076ce 0%, #004d88 100%);">
                <div>
                    <span class="badge bg-white bg-opacity-25 text-white fw-semibold rounded-pill px-3 py-1 mb-2" style="font-size: 11px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-headset me-1"></i> FREE CONSULTATION
                    </span>
                    <h5 class="modal-title fw-bold text-white mb-1" id="callbackModalLabel" style="font-size: 1.35rem;">Request a Callback</h5>
                    <p class="mb-0 text-white-50" style="font-size: 0.88rem;">Our certified health advisors will call you shortly to assist with test selection &amp; bookings.</p>
                </div>
                <button type="button" class="btn-close btn-close-white align-self-start shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Success Alert -->
                <div id="callbackSuccessAlert" class="alert alert-success d-none text-center p-4 border-0 rounded-4" style="background: #f0fdf4; border: 1px solid #bbf7d0 !important;">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white" style="width: 54px; height: 54px; font-size: 24px;">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    </div>
                    <h5 class="fw-bold text-success mb-2">Request Submitted!</h5>
                    <p class="text-secondary mb-0" id="callbackSuccessMsg" style="font-size: 0.95rem;">Thank you! Our health advisor will call you shortly.</p>
                </div>

                <!-- Error Alert -->
                <div id="callbackErrorAlert" class="alert alert-danger d-none py-2 px-3 mb-3 rounded-3" style="font-size: 0.9rem;"></div>

                <!-- Callback Form -->
                <form id="callbackEnquiryForm" action="{{ route('callcenter.enquiry.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="source_form" value="Need Help Callback Banner">

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-1">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" name="name" id="callbackName" class="form-control border-start-0 ps-0" placeholder="Enter your full name" required style="border-radius: 0 12px 12px 0; font-size: 0.95rem; height: 46px;">
                        </div>
                    </div>

                    <!-- Mobile Number -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-1">Mobile Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="tel" name="phone" id="callbackPhone" class="form-control border-start-0 ps-0" placeholder="10-digit mobile number" maxlength="10" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)" required style="border-radius: 0 12px 12px 0; font-size: 0.95rem; height: 46px;">
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-1">Email Address <small class="text-muted">(Optional)</small></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email" id="callbackEmail" class="form-control border-start-0 ps-0" placeholder="e.g. yourname@example.com" style="border-radius: 0 12px 12px 0; font-size: 0.95rem; height: 46px;">
                        </div>
                    </div>

                    <!-- Message / Test Need -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-1">How can we help? <small class="text-muted">(Optional)</small></label>
                        <textarea name="message" id="callbackMessage" rows="2" class="form-control rounded-3" placeholder="Tell us which test or health package you need help with..." style="font-size: 0.92rem;"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="callbackSubmitBtn" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold py-2.5 mt-2 shadow-sm" style="font-size: 1rem; background: linear-gradient(135deg, #0076ce 0%, #00569e 100%); border: none;">
                        <span class="btn-text"><i class="fa-solid fa-phone-volume me-2"></i> Request Callback Now</span>
                        <span class="btn-spinner d-none"><span class="spinner-border spinner-border-sm me-2"></span> Submitting...</span>
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                        <i class="fa-solid fa-shield-halved text-success"></i> 100% Privacy Guaranteed &bull; Zero Spam
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Persistent Bottom Navigation Bar (Matching App UI) -->
<nav class="mobile-bottom-nav d-lg-none py-1.5 bg-white border-top position-fixed bottom-0 start-0 w-100 d-flex justify-content-around shadow-lg"
    style="z-index: 999; box-shadow: 0 -4px 15px rgba(0,0,0,0.06); height: 58px;">
    
    <!-- Home (Active) -->
    <a href="{{ route('patient.dashboard') }}"
        class="nav-item text-center text-decoration-none small flex-grow-1 position-relative d-flex flex-column align-items-center justify-content-center"
        style="color: #0066cc;">
        <i class="fa-solid fa-house mb-0.5" style="font-size: 19px;"></i>
        <span style="font-size: 10.5px; font-weight: 700;">Home</span>
        <span class="position-absolute bottom-0 start-50 translate-middle-x rounded-pill" style="width: 24px; height: 2.5px; background-color: #0066cc;"></span>
    </a>

    <!-- Report -->
    @auth('patient')
        <a href="{{ route('patient.account') }}#reports"
            class="nav-item text-center text-decoration-none small flex-grow-1 d-flex flex-column align-items-center justify-content-center"
            style="color: #64748b;">
            <i class="fa-solid fa-file-medical mb-0.5" style="font-size: 19px;"></i>
            <span style="font-size: 10.5px; font-weight: 600;">Report</span>
        </a>
    @else
        <a href="{{ route('patient.login') }}"
            class="nav-item text-center text-decoration-none small flex-grow-1 d-flex flex-column align-items-center justify-content-center"
            style="color: #64748b;">
            <i class="fa-solid fa-file-medical mb-0.5" style="font-size: 19px;"></i>
            <span style="font-size: 10.5px; font-weight: 600;">Report</span>
        </a>
    @endauth

    <!-- WhatsApp -->
    @php
        $waBottom = !empty($appSettings->primary_phone) ? preg_replace('/[^0-9]/', '', $appSettings->primary_phone) : '1234567890';
        $callBottom = !empty($appSettings->primary_phone) ? preg_replace('/[^0-9+]/', '', $appSettings->primary_phone) : '+9118001234567';
    @endphp
    <a href="https://wa.me/{{ $waBottom }}" target="_blank"
        class="nav-item text-center text-decoration-none small flex-grow-1 d-flex flex-column align-items-center justify-content-center"
        style="color: #25D366;">
        <i class="fa-brands fa-whatsapp mb-0.5" style="font-size: 21px;"></i>
        <span style="font-size: 10.5px; font-weight: 600; color: #475569;">WhatsApp</span>
    </a>

    <!-- Call -->
    <a href="tel:{{ $callBottom }}" 
        class="nav-item text-center text-decoration-none small flex-grow-1 d-flex flex-column align-items-center justify-content-center"
        style="color: #0066cc;">
        <i class="fa-solid fa-phone mb-0.5" style="font-size: 18px;"></i>
        <span style="font-size: 10.5px; font-weight: 600; color: #475569;">Call</span>
    </a>

    <!-- Menu -->
    <button class="nav-item border-0 bg-transparent text-center small flex-grow-1 d-flex flex-column align-items-center justify-content-center"
        type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" style="color: #64748b;">
        <i class="fa-solid fa-table-cells-large mb-0.5" style="font-size: 19px;"></i>
        <span style="font-size: 10.5px; font-weight: 600;">Menu</span>
    </button>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenu) {
        mobileMenu.addEventListener('show.bs.offcanvas', function () {
            document.querySelectorAll('.search-dropdown').forEach(function(el) {
                el.classList.add('d-none');
            });
            if (document.activeElement && (document.activeElement.tagName === 'INPUT' || document.activeElement.tagName === 'TEXTAREA')) {
                document.activeElement.blur();
            }
        });
    }

    // Auto-close mobile sidebar drawer on desktop resize (>= 992px)
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            const menuEl = document.getElementById('mobileMenu');
            if (menuEl && typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                const instance = bootstrap.Offcanvas.getInstance(menuEl);
                if (instance) instance.hide();
            }
        }
    });

    const callbackForm = document.getElementById('callbackEnquiryForm');
    if (callbackForm) {
        callbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('callbackSubmitBtn');
            const btnText = btn ? btn.querySelector('.btn-text') : null;
            const btnSpinner = btn ? btn.querySelector('.btn-spinner') : null;
            const successAlert = document.getElementById('callbackSuccessAlert');
            const errorAlert = document.getElementById('callbackErrorAlert');
            const successMsg = document.getElementById('callbackSuccessMsg');
            const phoneInput = document.getElementById('callbackPhone');

            if (phoneInput && phoneInput.value.trim().length !== 10) {
                if (errorAlert) {
                    errorAlert.textContent = 'Please enter a valid 10-digit mobile number.';
                    errorAlert.classList.remove('d-none');
                }
                phoneInput.focus();
                return;
            }

            if (errorAlert) errorAlert.classList.add('d-none');
            if (btn) btn.disabled = true;
            if (btnText) btnText.classList.add('d-none');
            if (btnSpinner) btnSpinner.classList.remove('d-none');

            const formData = new FormData(callbackForm);

            fetch(callbackForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errData => {
                        throw errData;
                    });
                }
                return response.json();
            })
            .then(data => {
                callbackForm.classList.add('d-none');
                if (successAlert) {
                    if (data.message && successMsg) {
                        successMsg.textContent = data.message;
                    }
                    successAlert.classList.remove('d-none');
                }
                callbackForm.reset();
                setTimeout(() => {
                    const modalEl = document.getElementById('callbackModal');
                    if (modalEl) {
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                    }
                    setTimeout(() => {
                        callbackForm.classList.remove('d-none');
                        if (successAlert) successAlert.classList.add('d-none');
                        if (btn) btn.disabled = false;
                        if (btnText) btnText.classList.remove('d-none');
                        if (btnSpinner) btnSpinner.classList.add('d-none');
                    }, 400);
                }, 2800);
            })
            .catch(error => {
                if (btn) btn.disabled = false;
                if (btnText) btnText.classList.remove('d-none');
                if (btnSpinner) btnSpinner.classList.add('d-none');
                if (errorAlert) {
                    let errMsg = 'An error occurred while submitting your request. Please try again.';
                    if (error && error.errors) {
                        const firstKey = Object.keys(error.errors)[0];
                        if (firstKey) errMsg = error.errors[firstKey][0];
                    } else if (error && error.message) {
                        errMsg = error.message;
                    }
                    errorAlert.textContent = errMsg;
                    errorAlert.classList.remove('d-none');
                }
            });
        });
    }
});
</script>
