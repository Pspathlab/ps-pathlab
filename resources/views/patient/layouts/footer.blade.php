<footer>
    <div class="container">
        <div class="footer-grid">
            <!-- Column 1: Brand Info -->
            <div class="footer-col brand-col">
                <div class="footer-brand-header mb-3">
                    @if(!empty($branding?->site_logo) && file_exists(public_path('storage/' . $branding->site_logo)))
                        <a href="{{ route('patient.dashboard') }}" class="d-inline-block footer-logo-link">
                            <img src="{{ asset('storage/' . $branding->site_logo) }}" 
                                 alt="{{ $appSettings->site_name ?? 'PS PathLab' }}" 
                                 class="footer-brand-logo" 
                                 style="max-height: 48px; max-width: 220px; width: auto; object-fit: contain; display: block;">
                        </a>
                    @elseif(file_exists(public_path('frontend/logo.png')))
                        <a href="{{ route('patient.dashboard') }}" class="d-inline-block footer-logo-link">
                            <img src="{{ asset('frontend/logo.png') }}" 
                                 alt="{{ $appSettings->site_name ?? 'PS PathLab' }}" 
                                 class="footer-brand-logo" 
                                 style="max-height: 48px; max-width: 220px; width: auto; object-fit: contain; display: block;">
                        </a>
                    @else
                        <h3 class="footer-brand-title text-white fw-bold mb-0">{{ $appSettings->site_name ?? 'PS PathLab' }}</h3>
                    @endif
                </div>
                <p>{{ !empty($appSettings->footer_about) ? $appSettings->footer_about : 'Leading diagnostic service provider committed to delivering accurate and reliable results with cutting-edge technology.' }}</p>
                <div class="social-links">
                    @if(!empty($appSettings->facebook_url))
                        <a href="{{ $appSettings->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($appSettings->twitter_url))
                        <a href="{{ $appSettings->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    @endif
                    @if(!empty($appSettings->instagram_url))
                        <a href="{{ $appSettings->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    @endif
                    @if(!empty($appSettings->linkedin_url))
                        @php
                            $linkedinUrl = $appSettings->linkedin_url;
                            if (!str_starts_with($linkedinUrl, 'http://') && !str_starts_with($linkedinUrl, 'https://')) {
                                $linkedinUrl = 'https://' . $linkedinUrl;
                            }
                        @endphp
                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    @endif
                    @if(!empty($appSettings->youtube_url))
                        @php
                            $ytUrl = $appSettings->youtube_url;
                            if (!str_starts_with($ytUrl, 'http://') && !str_starts_with($ytUrl, 'https://')) {
                                $ytUrl = 'https://www.youtube.com/' . (str_starts_with($ytUrl, 'UC') ? 'channel/' . $ytUrl : $ytUrl);
                            }
                        @endphp
                        <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    @endif
                    @if(!empty($appSettings->pinterest_url))
                        <a href="{{ $appSettings->pinterest_url }}" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
                    @endif
                    @if(!empty($appSettings->google_plus_url))
                        <a href="{{ $appSettings->google_plus_url }}" target="_blank" rel="noopener noreferrer" aria-label="Google Maps"><i class="fa-solid fa-location-dot"></i></a>
                    @endif
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('patient.dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about-us') }}">About Us</a></li>
                    <li><a href="{{ route('tests.index') }}">Lab Tests</a></li>
                    <li><a href="{{ route('packages.index') }}">Health Packages</a></li>
                    <li><a href="{{ route('labs.all') }}">Our Labs</a></li>
                    <li><a href="{{ route('blogs.index') }}">Blogs</a></li>
                    @if(!empty($footerQuickLinks) && $footerQuickLinks->isNotEmpty())
                        @foreach($footerQuickLinks as $page)
                            @if(!in_array($page->slug, ['about-us', 'contact-us']))
                                <li><a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                            @endif
                        @endforeach
                    {{-- @else
                        <li><a href="{{ route('page.show', 'terms-conditions') }}">Terms and Conditions</a></li>
                        <li><a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a></li> --}}
                    @endif
                    
                </ul>
            </div>

            <!-- Column 3: Help -->
            <div class="footer-col">
                <h3>Help</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('faq') }}">FAQs</a></li>
                    @if(!empty($footerHelp) && $footerHelp->isNotEmpty())
                        @foreach($footerHelp as $page)
                            <li><a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                        @endforeach
                    @endif

                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    {{-- <li><a href="{{ route('tests.index') }}?q=CBC">Complete Blood Count</a></li>
                    <li><a href="{{ route('tests.index') }}?q=Thyroid">Thyroid Profile</a></li>
                    <li><a href="{{ route('tests.index') }}?q=Lipid">Lipid Profile</a></li>
                    <li><a href="{{ route('tests.index') }}?q=Diabetes">Diabetes Screening</a></li> --}}
                </ul>

            </div>

            <!-- Column 4: Contact Us -->
            <div class="footer-col">
                <h3>Contact Us</h3>
                <ul class="footer-links">
                    <li>
                        <a href="tel:{{ $appSettings->primary_phone ?? '1800-123-4567' }}" style="display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-phone-volume" style="margin-top: 4px;"></i>
                            <span>
                                {{ $appSettings->primary_phone ?? '1800-123-4567' }}<br>
                                <small style="font-size: 12px; opacity: 0.8;">Mon-Sun: 7AM - 9PM</small>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $appSettings->website_email ?? 'info@pspathlab.com' }}" style="display: flex; align-items: center; gap: 10px; text-transform: lowercase;">
                            <i class="fa-regular fa-envelope"></i>
                            <span>{{ $appSettings->website_email ?? 'info@pspathlab.com' }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" style="display: flex; align-items: flex-start; gap: 10px; cursor: default;">
                            <i class="fa-solid fa-location-dot" style="margin-top: 4px;"></i>
                            <span style="line-height: 1.4;">
                                Corporate Office:<br>
                                {{ $appSettings->business_address ?? 'Delhi / NCR, India' }}
                            </span>
                        </a>
                    </li>
                    @if(!empty($footerContact) && $footerContact->isNotEmpty())
                        @foreach($footerContact as $page)
                            <li><a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>

        <!-- Footer Bottom / Copyright Section -->
        <div class="footer-bottom">
            <div class="footer-bottom-inner">
                <div class="copyright-text">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} <span class="text-white fw-semibold">{{ $appSettings->website_title ?? 'PS PathLab' }}</span>. All rights reserved.
                    </p>
                </div>
                
                <div class="footer-badge">
                    <span class="badge-nabl"><i class="fa-solid fa-shield-halved text-primary me-1"></i> 100% Secure & Certified</span>
                </div>
            </div>
        </div>
    </div>
</footer>