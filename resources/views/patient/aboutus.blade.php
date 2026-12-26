@extends('patient.layouts.app')

@section('style')
<style>
    /* --- Reset & Root Variables --- */
    :root {
        --primary: #005691;
        --primary-dark: #002d51;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --footer-bg: #0b1320;
        --accent-blue: #e2f1ff;
        --transition: all 0.3s ease;
    }

    .about-page-wrapper {
        font-family: 'Inter', sans-serif;
        color: var(--text-dark);
        background-color: var(--bg-white);
        line-height: 1.6;
    }

    .about-page-wrapper .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .about-page-wrapper section {
        padding: 80px 0;
    }

    .about-page-wrapper .section-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: var(--primary-dark);
        text-align: center;
        margin-bottom: 48px;
        position: relative;
    }

    /* --- 1. Hero Banner Section --- */
    .hero-section {
        background-color: var(--primary);
        color: var(--bg-white);
        text-align: center;
        padding: 80px 0;
    }
    .hero-section h1 {
        font-size: 2.75rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: #ffffff;
    }
    .hero-section p {
        font-size: 1.15rem;
        max-width: 800px;
        margin: 0 auto;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 400;
        line-height: 1.6;
    }

    /* --- 2. Counter Stats Section --- */
    .stats-section {
        padding: 60px 0 20px;
        background-color: var(--bg-white);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        text-align: center;
    }
    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .stat-icon {
        background-color: var(--accent-blue);
        color: var(--primary);
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 16px;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 4px;
    }
    .stat-label {
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* --- 3. Our Story Section --- */
    .story-content {
        max-width: 850px;
        margin: 0 auto;
    }
    .story-content p {
        font-size: 1.05rem;
        color: var(--text-muted);
        margin-bottom: 24px;
        text-align: justify;
    }
    .story-content p:last-child {
        margin-bottom: 0;
    }

    /* --- 4. Our Values Section --- */
    .values-section {
        background-color: var(--bg-light);
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
    }
    .value-card {
        background: var(--bg-white);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 32px;
        display: flex;
        gap: 20px;
        align-items: flex-start;
        transition: var(--transition);
    }
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
    .value-icon {
        background-color: var(--accent-blue);
        color: var(--primary);
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .value-info h3 {
        font-size: 1.25rem;
        color: var(--primary-dark);
        margin-bottom: 8px;
        font-weight: 600;
    }
    .value-info p {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    /* --- 5. Experts Section --- */
    .experts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
    }
    .expert-card {
        background: var(--bg-white);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 32px 24px;
        text-align: center;
        transition: var(--transition);
    }
    .expert-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border-color: var(--primary);
    }
    .expert-avatar {
        background-color: var(--accent-blue);
        color: var(--primary);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        margin: 0 auto 18px;
        overflow: hidden;
        border: 3px solid #e2e8f0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        position: relative;
    }
    .expert-avatar img.expert-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }
    .expert-card h3 {
        font-size: 1.2rem;
        color: var(--primary-dark);
        margin-bottom: 4px;
    }
    .expert-role {
        color: var(--primary);
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 12px;
    }
    .expert-desc {
        color: var(--text-muted);
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    /* --- 6. Accreditations Section --- */
    .accreditations-section {
        background-color: var(--primary);
        color: var(--bg-white);
        text-align: center;
        padding: 60px 0;
    }
    .accreditations-section h2 {
        color: var(--bg-white);
        margin-bottom: 12px;
        font-size: 2rem;
    }
    .accreditations-section p {
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 32px;
        font-size: 1rem;
    }
    .badge-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 16px;
    }
    .badge {
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 10px 24px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #ffffff;
        letter-spacing: 0.5px;
        transition: var(--transition);
    }
    .badge:hover {
        background-color: var(--bg-white);
        color: var(--primary) !important;
    }

    /* --- Responsive Breakpoints --- */
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
        }
    }

    @media (max-width: 768px) {
        .about-page-wrapper section {
            padding: 60px 0;
        }
        .hero-section h1 {
            font-size: 2.2rem;
        }
        .hero-section p {
            font-size: 1rem;
        }
        .value-card {
            padding: 24px;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
</style>
@endsection

@section('content')
<div class="about-page-wrapper">
    <section class="hero-section">
        <div class="container">
            <h1>About PS PathLab</h1>
            <p>Delivering accurate, affordable, and accessible diagnostic services across India since 2023. Science you can trust. Care you can feel.</p>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-user-group"></i></div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Patients Daily</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-flask"></i></div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Total Tests Offered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Collection Centers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-city"></i></div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Cities Covered</div>
                </div>
            </div>
        </div>
    </section>

    <section class="story-section">
        <div class="container">
            <h2 class="section-title">Our Story</h2>
            <div class="story-content">
                <p>PS PathLab was founded in 2023 with a clear mission: to make high-quality diagnostic testing accessible, affordable, and accurate for every patient. Headquartered in Delhi, we have rapidly grown into a trusted name in pathology, operating across 50+ cities with 150+ collection centers nationwide.</p>
                <p>Our state-of-the-art central reference laboratory in Delhi is equipped with the latest automated diagnostic platforms, serving over 1,000 patients every single day. With a comprehensive menu of 1,000+ tests — from routine blood work and biochemistry to advanced molecular diagnostics — we cover every aspect of your health under one roof.</p>
                <p>We believe that a lab report is more than just numbers on a page. It is a critical tool that guides clinical decisions and impacts lives. That is why every sample that enters our lab is handled with the utmost care, precision, and scientific rigor — because your health deserves nothing less.</p>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2 class="section-title">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="value-info">
                        <h3>Accuracy You Can Trust</h3>
                        <p>Every test is run on NABL-accredited equipment with stringent quality controls to ensure precise, reliable results.</p>
                    </div>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                    <div class="value-info">
                        <h3>Patient-First Approach</h3>
                        <p>We put comfort and convenience at the heart of every interaction — from easy booking to doorstep sample collection.</p>
                    </div>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-microscope"></i></div>
                    <div class="value-info">
                        <h3>Advanced Technology</h3>
                        <p>Our labs use state-of-the-art automated analysers and AI-assisted reporting for faster, more accurate diagnostics.</p>
                    </div>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="value-info">
                        <h3>Timely Reports</h3>
                        <p>Most reports are delivered within 24 hours, with critical values communicated immediately to the patient and physician.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="experts-section">
        <div class="container">
            <h2 class="section-title">Meet Our Experts</h2>
            <div class="experts-grid">
                @if(isset($experts) && $experts->count() > 0)
                    @foreach($experts as $expert)
                        <div class="expert-card">
                            <div class="expert-avatar">
                                @if(!empty($expert->image))
                                    <img src="{{ asset('storage/' . $expert->image) }}" alt="{{ $expert->name }}" class="expert-img" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'fa-solid fa-user-doctor\'></i>';">
                                @else
                                    <i class="fa-solid fa-user-doctor"></i>
                                @endif
                            </div>
                            <h3>{{ $expert->name }}</h3>
                            <div class="expert-role">{{ $expert->designation }}</div>
                            <p class="expert-desc">{{ $expert->description }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="expert-card">
                        <div class="expert-avatar"><i class="fa-solid fa-user-doctor"></i></div>
                        <h3>Dr. Binjul Juneja</h3>
                        <div class="expert-role">Chief Pathologist</div>
                        <p class="expert-desc">Expert in clinical & anatomical pathology</p>
                    </div>
                    <div class="expert-card">
                        <div class="expert-avatar"><i class="fa-solid fa-user-doctor"></i></div>
                        <h3>Dr. M. Kumar</h3>
                        <div class="expert-role">Chief Consultant</div>
                        <p class="expert-desc">Senior consultant in diagnostic medicine</p>
                    </div>
                    <div class="expert-card">
                        <div class="expert-avatar"><i class="fa-solid fa-user-doctor"></i></div>
                        <h3>Dr. Mohini Kashyap</h3>
                        <div class="expert-role">Chief Microbiologist</div>
                        <p class="expert-desc">Specialist in infectious disease & microbiology</p>
                    </div>
                    <div class="expert-card">
                        <div class="expert-avatar"><i class="fa-solid fa-user-doctor"></i></div>
                        <h3>Dr. Vikas</h3>
                        <div class="expert-role">Chief Molecular Biologist</div>
                        <p class="expert-desc">Expert in molecular diagnostics & genomics</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="accreditations-section">
        <div class="container">
            <h2>Accreditations & Certifications</h2>
            <p>We are proud to be recognised by leading national and international bodies.</p>
            <div class="badge-container">
                <div class="badge">NABL Accredited</div>
                <div class="badge">ISO 15189:2022</div>
                <div class="badge">CAP Certified</div>
                <div class="badge">ICMR Approved</div>
                <div class="badge">WHO GMP Compliant</div>
            </div>
        </div>
    </section>
</div>
@endsection