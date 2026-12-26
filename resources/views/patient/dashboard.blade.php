@extends('patient.layouts.app')

@section('title', 'Home')

@section('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
/* --- Blog Card Styles --- */
.blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}
.blog-card {
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #edf2f7;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    height: 100%;
}
.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
}
.blog-card .card-visual {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
}
.blog-card-body {
    padding: 24px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.blog-card-body h3 {
    font-size: 1.25rem;
    color: #002d51;
    margin-bottom: 12px;
    font-weight: 700;
    line-height: 1.4;
}
.blog-card-body h3 a:hover {
    color: #005691 !important;
}
.blog-card-body p {
    color: #64748b;
    font-size: 0.95rem;
    margin-bottom: 20px;
    flex: 1;
}
.card-footer-link {
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.95rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.card-footer-link:hover {
    gap: 10px;
}
.meta-info {
    display: flex;
    gap: 20px;
    color: #64748b;
    font-size: 0.88rem;
    margin-bottom: 24px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 16px;
}
.meta-info span {
    display: flex;
    align-items: center;
    gap: 6px;
}
@media (max-width: 992px) {
    .blog-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .blog-grid { grid-template-columns: 1fr; }
}

/* --- Swiper Styles & Bottom-Fixed Card Buttons --- */
.swiper-container-wrapper {
    position: relative;
    padding: 10px 50px; /* Creates space outside the cards for arrows */
}
.swiper-button-prev {
    left: 0 !important;
}
.swiper-button-next {
    right: 0 !important;
}
.swiper-button-next, .swiper-button-prev {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    width: 40px !important;
    height: 40px !important;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    color: #0b5c56 !important;
}
.swiper-button-next:after, .swiper-button-prev:after {
    font-size: 16px !important;
    font-weight: bold;
}
.swiper-button-next:hover, .swiper-button-prev:hover {
    background: #0b5c56;
    color: #ffffff !important;
}
.swiper {
    padding: 15px 5px !important;
    margin: -15px -5px !important;
}
.swiper-wrapper {
    display: flex !important;
    align-items: stretch !important;
}
.swiper-slide {
    height: auto !important;
    display: flex !important;
    flex-direction: column !important;
}

/* Equal Sizing & Fixed Bottom Buttons for All Swiper Cards */
.swiper-wrapper {
    display: flex !important;
    align-items: stretch !important;
}
.swiper-slide {
    height: auto !important;
    display: flex !important;
    flex-direction: column !important;
}

/* Popular Test Cards - Equal Size & Fixed Bottom Action Buttons */
.test-card {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    padding: 24px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    height: 100% !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    box-sizing: border-box !important;
    transition: all 0.25s ease !important;
}
.test-card:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}
.test-card-body {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
}
.test-card .card-top {
    display: flex !important;
    justify-content: space-between !important;
    align-items: flex-start !important;
    margin-bottom: 8px !important;
    gap: 10px !important;
}
.test-card .test-title {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #000000 !important;
    min-height: 52px !important;
    max-height: 52px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    line-height: 1.4 !important;
    margin-bottom: 8px !important;
}
.test-card .test-desc {
    font-size: 13.5px !important;
    color: #64748b !important;
    min-height: 40px !important;
    max-height: 40px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    line-height: 1.4 !important;
    margin-bottom: 14px !important;
}
.test-card .meta-info {
    display: flex !important;
    gap: 16px !important;
    font-size: 13px !important;
    color: #64748b !important;
    margin-top: auto !important;
    margin-bottom: 14px !important;
    border-bottom: none !important;
    padding-bottom: 0 !important;
    min-height: 22px !important;
}
.test-card-footer {
    margin-top: auto !important;
    width: 100% !important;
    padding-top: 14px !important;
    border-top: 1px solid #e2e8f0 !important;
}
.test-card-footer .price-row {
    display: flex !important;
    align-items: baseline !important;
    gap: 8px !important;
    min-height: 32px !important;
    margin-bottom: 12px !important;
}
.test-card-footer .price-row .current-price {
    font-size: 22px !important;
    font-weight: 700 !important;
    color: #0076ce !important;
}
.test-card-footer .price-row .original-price {
    font-size: 13px !important;
    color: #94A3B8 !important;
    text-decoration: line-through !important;
}
.test-card-footer .add-to-cart-btn {
    width: 100% !important;
    height: 44px !important;
    background-color: #0076ce !important;
    color: #ffffff !important;
    border: none !important;
    padding: 10px 16px !important;
    border-radius: 8px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    margin-top: auto !important;
}

/* Health Package Cards - Equal Size & Fixed Bottom Action Buttons */
.package-card {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 16px !important;
    padding: 24px !important;
    position: relative !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    height: 100% !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    box-sizing: border-box !important;
    transition: all 0.25s ease !important;
}
.package-card:hover {
    transform: translateY(-5px) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1) !important;
}
.package-card-body {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 1 auto !important;
}
.package-card h3 {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
    margin-bottom: 8px !important;
    line-height: 1.35 !important;
    min-height: 52px !important;
    max-height: 52px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}
.package-card .popular-tag {
    position: absolute !important;
    top: -14px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    background: #0076CE !important;
    color: white !important;
    padding: 4px 18px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    border-radius: 20px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}
.package-card .pack-badge {
    position: absolute !important;
    top: 24px !important;
    right: 24px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    padding: 3px 8px !important;
    border-radius: 6px !important;
}
.package-card .pack-desc {
    font-size: 13.5px !important;
    color: #64748b !important;
    line-height: 1.4 !important;
    min-height: 40px !important;
    max-height: 40px !important;
    margin-bottom: 12px !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}
.package-card .pack-meta {
    display: flex !important;
    gap: 16px !important;
    font-size: 13px !important;
    color: #64748b !important;
    margin-bottom: 10px !important;
    min-height: 20px !important;
}
.package-card .pack-target {
    font-size: 13px !important;
    color: #0076ce !important;
    font-weight: 600 !important;
    margin-bottom: 12px !important;
    min-height: 20px !important;
}
.package-card .pack-includes {
    border-top: 1px solid #e2e8f0 !important;
    padding-top: 12px !important;
    margin-top: auto !important;
    margin-bottom: 12px !important;
    min-height: 155px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
}
.package-card .pack-includes h4 {
    font-size: 13.5px !important;
    font-weight: 700 !important;
    margin-bottom: 8px !important;
    color: #0f172a !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
}
.package-card .pack-includes ul {
    list-style: none !important;
    padding-left: 0 !important;
    margin-bottom: 6px !important;
}
.package-card .pack-includes ul li {
    font-size: 13px !important;
    color: #475569 !important;
    margin-bottom: 5px !important;
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}
.view-more-includes-link {
    color: #0076ce !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
    transition: all 0.2s ease !important;
    margin-top: 4px !important;
    cursor: pointer !important;
}
.view-more-includes-link:hover {
    color: #004d88 !important;
    text-decoration: underline !important;
    transform: translateX(2px) !important;
}
.package-card-footer {
    margin-top: auto !important;
    width: 100% !important;
    padding-top: 14px !important;
    border-top: 1px solid #e2e8f0 !important;
}
.package-card-footer .price-row {
    display: flex !important;
    align-items: baseline !important;
    gap: 8px !important;
    min-height: 32px !important;
    margin-bottom: 12px !important;
}
.package-card-footer .price-row .current-price {
    font-size: 22px !important;
    font-weight: 700 !important;
    color: #0076ce !important;
}
.package-card-footer .price-row .original-price {
    font-size: 13px !important;
    color: #94A3B8 !important;
    text-decoration: line-through !important;
}
.package-card-footer .add-to-cart-btn,
.package-card-footer .btn {
    width: 100% !important;
    height: 44px !important;
    background-color: #0076ce !important;
    color: #ffffff !important;
    border: none !important;
    padding: 10px 16px !important;
    border-radius: 8px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    margin-top: auto !important;
}

/* Health Concern Category Tabs & Item Enhancements */
.concern-category-tabs {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.concern-tab-btn {
    background: #ffffff;
    color: #475569;
    border: 1.5px solid #e2e8f0;
    padding: 8px 22px;
    border-radius: 50px;
    font-size: 0.92rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.03);
}
.concern-tab-btn:hover {
    border-color: #0076ce;
    color: #0076ce;
    background: #f0f7ff;
}
.concern-tab-btn.active {
    background: #0076ce;
    color: #ffffff;
    border-color: #0076ce;
    box-shadow: 0 4px 14px rgba(0, 118, 206, 0.3);
}
.concern-tab-badge {
    background: #f1f5f9;
    color: #475569;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 10px;
    font-weight: 700;
}
.concern-tab-btn.active .concern-tab-badge {
    background: rgba(255,255,255,0.25);
    color: #ffffff;
}
.concern-badge-pill {
    font-size: 0.68rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 12px;
    margin-top: 4px;
    display: inline-block;
    letter-spacing: 0.3px;
}
.badge-pathology {
    background: #e0f2fe;
    color: #0369a1;
}
.badge-radiology {
    background: #fef3c7;
    color: #92400e;
}
.concern-item .concern-circle {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: #f8fafc;
    border: 2px solid #edf2f7;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px auto;
    font-size: 26px;
    color: #0076ce;
    box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    overflow: hidden;
}
.concern-item:hover .concern-circle {
    transform: translateY(-5px);
    background: #0076ce;
    color: #ffffff;
    border-color: #0076ce;
    box-shadow: 0 8px 20px rgba(0, 118, 206, 0.25);
}
.concern-item:hover .concern-circle img {
    transform: scale(1.08);
}
.concern-item .concern-name {
    font-size: 0.92rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 2px;
    transition: color 0.2s;
    display: block;
}
.concern-item:hover .concern-name {
    color: #0076ce;
}

    /* --- VIEW ALL & VIEW MORE / LESS DESKTOP & GLOBAL BUTTON STYLES --- */
    .view-all-btn-outline {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: #ffffff !important;
        border: 1.5px solid #0076ce !important;
        color: #0076ce !important;
        padding: 9px 24px !important;
        border-radius: 50px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        letter-spacing: 0.2px !important;
        box-shadow: 0 2px 8px rgba(0, 118, 206, 0.1) !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
        outline: none !important;
        text-decoration: none !important;
        white-space: nowrap !important;
    }

    .view-all-btn-outline a,
    .view-all-btn-outline a.view-all-link {
        color: inherit !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
    }

    .view-all-btn-outline i {
        font-size: 12px !important;
        transition: transform 0.25s ease !important;
    }

    .view-all-btn-outline:hover {
        background: linear-gradient(135deg, #0076ce 0%, #005691 100%) !important;
        color: #ffffff !important;
        border-color: #005691 !important;
        box-shadow: 0 4px 14px rgba(0, 118, 206, 0.28) !important;
        transform: translateY(-2px) !important;
        text-decoration: none !important;
    }

    .view-all-btn-outline:hover a,
    .view-all-btn-outline:hover a.view-all-link {
        color: #ffffff !important;
    }

    .view-all-btn-outline:hover i {
        transform: translateX(4px) !important;
        color: #ffffff !important;
    }

    .view-all-btn-outline:active {
        transform: translateY(0) !important;
        box-shadow: 0 2px 6px rgba(0, 118, 206, 0.2) !important;
    }

    /* --- TOGGLE VIEW MORE / LESS BUTTON (DESKTOP & GLOBAL) --- */
    .btn-toggle-view-more {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;
        background: #ffffff !important;
        color: #0076ce !important;
        border: 1.5px solid #0076ce !important;
        border-radius: 50px !important;
        padding: 10px 28px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        letter-spacing: 0.2px !important;
        box-shadow: 0 3px 12px rgba(0, 118, 206, 0.12) !important;
        cursor: pointer !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        outline: none !important;
        text-decoration: none !important;
        min-height: 44px !important;
        white-space: nowrap !important;
    }

    .btn-toggle-view-more .btn-icon-circle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 22px !important;
        height: 22px !important;
        border-radius: 50% !important;
        background: #eef7ff !important;
        color: #0076ce !important;
        font-size: 11px !important;
        transition: all 0.25s ease !important;
    }

    .btn-toggle-view-more:hover, 
    .btn-toggle-view-more:focus {
        background: linear-gradient(135deg, #0076ce 0%, #005691 100%) !important;
        color: #ffffff !important;
        border-color: #005691 !important;
        box-shadow: 0 6px 18px rgba(0, 118, 206, 0.28) !important;
        transform: translateY(-2px) !important;
        text-decoration: none !important;
    }

    .btn-toggle-view-more:hover .btn-icon-circle,
    .btn-toggle-view-more:focus .btn-icon-circle {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }

    /* Expanded state: View Less mode */
    .btn-toggle-view-more.is-expanded-btn {
        background: linear-gradient(135deg, #0076ce 0%, #005691 100%) !important;
        color: #ffffff !important;
        border-color: #005691 !important;
        box-shadow: 0 4px 14px rgba(0, 118, 206, 0.22) !important;
    }

    .btn-toggle-view-more.is-expanded-btn .btn-icon-circle {
        background: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
    }

    .btn-toggle-view-more.is-expanded-btn:hover {
        background: linear-gradient(135deg, #005691 0%, #003e6b 100%) !important;
        color: #ffffff !important;
        border-color: #003e6b !important;
        box-shadow: 0 6px 20px rgba(0, 45, 81, 0.3) !important;
    }

    .btn-toggle-view-more:active {
        transform: translateY(0) !important;
        box-shadow: 0 2px 8px rgba(0, 118, 206, 0.2) !important;
    }

    /* --- PACKAGE CARD VIEW MORE / DETAILS LINK --- */
    .pack-view-more-wrap {
        margin-top: 8px !important;
        display: flex !important;
        align-items: center !important;
    }

    .view-more-includes-link {
        color: #0076ce !important;
        background: #f0f7ff !important;
        border: 1px solid #d0e7fb !important;
        border-radius: 20px !important;
        padding: 4px 12px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
    }

    .view-more-includes-link i {
        font-size: 10px !important;
        transition: transform 0.2s ease !important;
    }

    .view-more-includes-link:hover {
        background: #0076ce !important;
        color: #ffffff !important;
        border-color: #0076ce !important;
        transform: translateX(2px) !important;
        box-shadow: 0 2px 8px rgba(0, 118, 206, 0.25) !important;
        text-decoration: none !important;
    }

    .view-more-includes-link:hover i {
        transform: translateX(2px) !important;
        color: #ffffff !important;
    }

    /* --- FAQ ALL LINK BUTTON (DESKTOP & GLOBAL) --- */
    .faq-all-link-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        background: #f0f7ff !important;
        color: #0076ce !important;
        border: 1.5px solid #d0e7fb !important;
        border-radius: 50px !important;
        padding: 10px 24px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        letter-spacing: 0.2px !important;
        text-decoration: none !important;
        min-height: 44px !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        cursor: pointer !important;
    }

    .faq-all-link-btn i {
        font-size: 12px !important;
        transition: transform 0.25s ease !important;
    }

    .faq-all-link-btn:hover {
        background: #e1effe !important;
        color: #005691 !important;
        border-color: #0076ce !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(0, 118, 206, 0.15) !important;
        text-decoration: none !important;
    }

    .faq-all-link-btn:hover i {
        transform: translateX(3px) !important;
    }

    .faq-all-link-btn:active {
        transform: translateY(0) !important;
    }

@media (max-width: 768px) {
    .swiper-container-wrapper { padding: 10px 0; }
    .swiper-button-next, .swiper-button-prev { display: none !important; }

    /* Convert Card Swipers into Grid on Mobile & show only 3 cards by default */
    .swiper-container-wrapper:not(#reviews-swiper-wrapper) .swiper-wrapper {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 15px;
        transform: none !important;
        width: 100% !important;
    }
    
    .swiper-container-wrapper:not(#reviews-swiper-wrapper) .swiper-slide {
        width: 100% !important;
        margin-right: 0 !important;
        height: auto !important;
    }

    /* Show only first 3 cards in each section on mobile screen view when NOT expanded */
    .swiper-container-wrapper:not(.is-expanded):not(#reviews-swiper-wrapper) .swiper-slide:nth-child(n+4) {
        display: none !important;
    }

    /* When expanded, reveal all slides with smooth fade-in */
    .swiper-container-wrapper.is-expanded:not(#reviews-swiper-wrapper) .swiper-slide {
        display: flex !important;
        animation: fadeInCard 0.25s ease-in-out forwards;
    }

    /* Categories & Concerns: 3 columns grid on mobile */
    #categories-swiper-wrapper .swiper-wrapper,
    .concern-swiper-wrapper-tab .swiper-wrapper {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 12px !important;
    }

    .swiper-container-wrapper:not(.is-expanded) #categories-swiper .swiper-slide:nth-child(n+7),
    .swiper-container-wrapper:not(.is-expanded) .concern-swiper-wrapper-tab .swiper-slide:nth-child(n+7) {
        display: none !important;
    }

    .swiper-container-wrapper.is-expanded #categories-swiper .swiper-slide,
    .swiper-container-wrapper.is-expanded .concern-swiper-wrapper-tab .swiper-slide {
        display: flex !important;
    }

    @keyframes fadeInCard {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn-toggle-view-more {
        padding: 9px 20px !important;
        font-size: 13.5px !important;
    }

    .test-card {
        padding: 16px 14px 14px 14px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        height: 100% !important;
    }
    .test-card .test-title {
        font-size: 15px !important;
        min-height: 42px !important;
        max-height: 42px !important;
        line-height: 1.35 !important;
        margin-bottom: 6px !important;
    }
    .test-card .test-desc {
        font-size: 12.5px !important;
        min-height: 36px !important;
        max-height: 36px !important;
        margin-bottom: 10px !important;
    }
    .test-card .meta-info {
        font-size: 11.5px !important;
        gap: 8px !important;
        min-height: 20px !important;
        margin-bottom: 10px !important;
    }
    .test-card-footer {
        margin-top: auto !important;
        padding-top: 10px !important;
    }
    .test-card-footer .price-row {
        min-height: 28px !important;
        margin-bottom: 8px !important;
    }
    .test-card-footer .price-row .current-price {
        font-size: 18px !important;
    }
    .test-card-footer .add-to-cart-btn {
        height: 38px !important;
        font-size: 12.5px !important;
        padding: 8px 10px !important;
        margin-top: auto !important;
    }

    .package-card {
        padding: 18px 14px 14px 14px !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        height: 100% !important;
    }
    .package-card h3 {
        font-size: 15px !important;
        min-height: 42px !important;
        max-height: 42px !important;
        line-height: 1.35 !important;
        margin-bottom: 6px !important;
    }
    .package-card .pack-desc {
        font-size: 12px !important;
        min-height: 34px !important;
        max-height: 34px !important;
        margin-bottom: 8px !important;
    }
    .package-card .pack-meta {
        font-size: 11.5px !important;
        gap: 8px !important;
        min-height: 18px !important;
        margin-bottom: 8px !important;
    }
    .package-card .pack-target {
        font-size: 11.5px !important;
        min-height: 18px !important;
        margin-bottom: 8px !important;
    }
    .package-card .pack-includes {
        padding-top: 10px !important;
        min-height: 140px !important;
        max-height: none !important;
        overflow: visible !important;
        margin-bottom: 10px !important;
    }
    .package-card .pack-includes h4 {
        font-size: 12px !important;
        margin-bottom: 6px !important;
    }
    .package-card .pack-includes ul li {
        font-size: 12px !important;
        margin-bottom: 4px !important;
    }
    .view-more-includes-link {
        font-size: 12px !important;
    }
    .package-card-footer {
        margin-top: auto !important;
        padding-top: 10px !important;
    }
    .package-card-footer .price-row {
        min-height: 28px !important;
        margin-bottom: 8px !important;
    }
    .package-card-footer .price-row .current-price {
        font-size: 18px !important;
    }
    .package-card-footer .add-to-cart-btn {
        height: 38px !important;
        font-size: 12.5px !important;
        padding: 8px 10px !important;
        margin-top: auto !important;
    }
}

/* =========================================
   MOBILE HERO SECTION STYLES (< 768px)
   ========================================= */
.hero-v2-wrapper {
    background: linear-gradient(180deg, #0076ce 0%, #005fad 100%) !important;
    padding: 10px 0 18px 0 !important;
    position: relative !important;
    overflow: visible !important;
    z-index: 99999 !important;
}
.hero-v2-wrapper .container {
    padding-left: 12px !important;
    padding-right: 12px !important;
    position: relative !important;
    overflow: visible !important;
    z-index: 99999 !important;
}

/* Complete Health Checkup Promo Card */
.hero-v2-promo-card {
    width: 100% !important;
    background: linear-gradient(135deg, #eef7ff 0%, #e0f0fe 100%);
    border: 1px solid rgba(186, 220, 255, 0.7);
    border-radius: 18px;
    padding: 16px 14px 0 16px;
    margin-bottom: 12px;
    position: relative;
    z-index: 2;
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    box-sizing: border-box;
}
.hero-v2-promo-card::before {
    content: '';
    position: absolute;
    bottom: -15px;
    left: -15px;
    width: 90px;
    height: 90px;
    background: radial-gradient(circle, rgba(186, 220, 255, 0.7) 0%, rgba(237, 246, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.hero-v2-promo-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 60px;
    height: 60px;
    background: radial-gradient(circle, rgba(186, 220, 255, 0.7) 0%, rgba(237, 246, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.promo-left {
    flex: 1 1 58%;
    min-width: 0;
    padding-bottom: 16px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 2;
}
.promo-title {
    font-family: 'Poppins', sans-serif;
    color: #0b2546;
    font-weight: 800;
    font-size: clamp(1.15rem, 4.4vw, 1.42rem);
    line-height: 1.18;
    margin-bottom: 5px;
    letter-spacing: -0.25px;
}
.promo-subtitle {
    color: #0076ce;
    font-size: clamp(0.76rem, 2.6vw, 0.85rem);
    font-weight: 600;
    line-height: 1.3;
    margin-bottom: 12px;
}
.promo-btn {
    background: linear-gradient(135deg, #0076ce 0%, #005691 100%);
    color: #ffffff !important;
    border: none;
    border-radius: 50px;
    padding: 7px 18px;
    font-size: clamp(0.78rem, 2.6vw, 0.84rem);
    font-weight: 700;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    align-self: flex-start;
    box-shadow: 0 4px 12px rgba(0, 118, 206, 0.32);
    transition: all 0.2s ease;
    white-space: nowrap;
}
.promo-btn:hover {
    background: linear-gradient(135deg, #005691 0%, #003e6b 100%);
    color: #ffffff !important;
    transform: translateY(-1px);
}
.promo-right {
    flex: 0 0 42%;
    max-width: 44%;
    position: relative;
    display: flex;
    align-items: flex-end;
    justify-content: flex-end;
    padding-right: 0;
}
.promo-img {
    width: 100%;
    min-width: 120px;
    max-width: 165px;
    height: auto;
    object-fit: contain;
    display: block;
    align-self: flex-end;
    z-index: 1;
}
.promo-burst {
    position: absolute;
    right: 2px;
    top: 4px;
    background: #ffd600;
    color: #0b2546;
    font-size: clamp(0.46rem, 1.6vw, 0.52rem);
    font-weight: 800;
    width: clamp(50px, 13.5vw, 58px);
    height: clamp(50px, 13.5vw, 58px);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    line-height: 1.05;
    box-shadow: 0 3px 8px rgba(0,0,0,0.14);
    z-index: 3;
}
.promo-burst i {
    font-size: 8px;
    color: #0b2546;
    margin-top: 2px;
}

/* Floating Search Card */
.hero-v2-search-card {
    width: 100% !important;
    background: #ffffff;
    border-radius: 18px;
    padding: 12px;
    box-shadow: 0 6px 24px rgba(0, 20, 50, 0.14);
    position: relative;
    z-index: 1060;
    overflow: visible !important;
    box-sizing: border-box;
}
.hero-v2-search-input-row {
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 1.5px solid #d0dbe8;
    border-radius: 12px;
    padding: 6px 12px;
    height: 48px;
    margin-bottom: 8px;
    gap: 6px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.hero-v2-search-input-row:focus-within {
    border-color: #0076ce;
    box-shadow: 0 0 0 3px rgba(0, 118, 206, 0.12);
}
.hero-v2-search-input-row input {
    border: none;
    background: transparent;
    width: 100%;
    padding: 0 4px;
    outline: none;
    font-size: clamp(0.84rem, 2.7vw, 0.92rem);
    color: #1e293b;
    font-weight: 500;
}
.hero-v2-search-input-row input::placeholder {
    color: #64748b;
    font-size: clamp(0.78rem, 2.5vw, 0.85rem);
}
.hero-v2-search-input-row i {
    color: #0076ce;
    font-size: 1rem;
    transition: all 0.2s ease;
    flex-shrink: 0;
}
.hero-v2-search-input-row .mic-btn {
    color: #64748b;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    font-size: 1.05rem;
}
.hero-v2-search-input-row .mic-btn:hover {
    color: #0076ce;
}
.hero-v2-search-input-row .mic-btn.listening {
    color: #ef4444 !important;
    animation: micPulse 1s infinite alternate;
}
@keyframes micPulse {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(1.25); opacity: 0.7; }
}

.hero-v2-search-bottom-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    position: relative;
    z-index: 1;
}
.hero-v2-location-row {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    font-size: 0.8rem;
    flex: 1 1 auto;
    min-width: 0;
    background: #edf6ff;
    border-radius: 10px;
    margin-bottom: 0;
    border: none;
}
.hero-v2-location-row .loc-left {
    color: #0b2546;
    font-weight: 700;
    font-size: clamp(0.76rem, 2.5vw, 0.84rem);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
    max-width: 48%;
}
.hero-v2-location-row .loc-left i {
    color: #0076ce;
    font-size: 0.95rem;
    flex-shrink: 0;
}
.hero-v2-location-row .loc-divider {
    color: #cbd5e1;
    font-weight: 300;
    flex-shrink: 0;
}
.hero-v2-location-row .change-loc {
    color: #0076ce;
    font-size: clamp(0.72rem, 2.2vw, 0.78rem);
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hero-v2-location-row .change-loc:hover {
    color: #005fad;
    text-decoration: underline;
}
.hero-v2-search-btn {
    background: linear-gradient(135deg, #0076ce 0%, #005691 100%);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 700;
    font-size: clamp(0.82rem, 2.6vw, 0.88rem);
    transition: all 0.2s ease;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 3px 10px rgba(0, 118, 206, 0.3);
    flex-shrink: 0;
}
.hero-v2-search-btn:hover {
    background: linear-gradient(135deg, #005691 0%, #003e6b 100%);
    color: #ffffff;
}

@media (max-width: 380px) {
    .promo-title {
        font-size: 1.15rem !important;
    }
    .promo-subtitle {
        font-size: 0.74rem !important;
        margin-bottom: 10px !important;
    }
    .promo-btn {
        padding: 6px 14px !important;
        font-size: 0.75rem !important;
    }
    .hero-v2-search-input-row input {
        font-size: 0.82rem !important;
    }
    .hero-v2-search-input-row input::placeholder {
        font-size: 0.75rem !important;
    }
    .hero-v2-location-row {
        padding: 6px 6px !important;
        gap: 4px !important;
    }
    .hero-v2-search-btn {
        padding: 8px 12px !important;
        font-size: 0.8rem !important;
    }
}

/* --- 3 Mobile Quick Action Circle Buttons (Attachment UI) --- */
.hero-mobile-quick-actions {
    display: flex;
    justify-content: space-around;
    align-items: flex-start;
    margin-top: 18px;
    margin-bottom: 6px;
    padding: 0 4px;
    text-align: center;
    position: relative;
    z-index: 1;
}
.quick-action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none !important;
    flex: 1;
    max-width: 110px;
    transition: transform 0.2s ease;
}
.quick-action-item:active {
    transform: scale(0.95);
}
.quick-action-icon {
    width: 62px;
    height: 62px;
    background: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    box-shadow: 0 6px 18px rgba(0, 20, 50, 0.22);
    font-size: 24px;
    transition: all 0.2s ease;
}
.quick-action-icon.lab-tests-icon {
    color: #0076ce;
}
.quick-action-icon.health-packages-icon {
    color: #e11d48;
}
.quick-action-icon.mri-scan-icon {
    color: #ffffff;
}
.quick-action-icon .purple-scan-box {
    width: 32px;
    height: 32px;
    background: #7c3aed;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    line-height: 1;
    box-shadow: 0 2px 6px rgba(124, 58, 237, 0.35);
}
.quick-action-icon .purple-scan-box .scan-top {
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 1px;
}
.quick-action-icon .purple-scan-box .scan-bot {
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 0.5px;
}
.quick-action-label {
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.25;
    text-shadow: 0 1px 3px rgba(0, 25, 60, 0.3);
    white-space: normal;
    text-align: center;
}

.hero-v2-popular {
    padding-top: 10px;
    padding-bottom: 4px;
    position: relative;
    z-index: 1;
}
.hero-v2-popular-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
    color: #ffffff;
}
.hero-v2-popular-header h3 {
    font-size: 0.82rem;
    font-weight: 700;
    margin: 0;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 4px;
}
.hero-v2-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.hero-v2-pill {
    background: rgba(255, 255, 255, 0.95);
    color: #0076ce;
    border-radius: 20px;
    padding: 5px 12px;
    font-size: 0.76rem;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    transition: all 0.2s ease;
    display: inline-block;
}
.hero-v2-pill:hover,
.hero-v2-pill:active {
    background: #ffffff;
    color: #005fad;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.12);
}

/* =========================================
   DESKTOP HERO SECTION STYLES (>= 768px)
   ========================================= */
@media (min-width: 768px) {
    .hero-desktop {
        background: linear-gradient(180deg, #0076ce 0%, #08689E 100%);
        padding: 85px 20px 80px;
        text-align: center;
        color: white;
        position: relative;
        overflow: visible;
    }

    .hero-desktop .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .hero-desktop h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 2.6rem;
        font-weight: 700;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
        line-height: 1.25;
        color: #ffffff;
    }

    .hero-desktop p.hero-subtitle {
        font-size: 1.15rem;
        margin-bottom: 35px;
        color: rgba(255, 255, 255, 0.92);
        font-weight: 400;
        line-height: 1.5;
    }

    /* Search Banner */
    .hero-desktop .search-banner {
        position: relative;
        width: 100%;
        max-width: 880px;
        margin: 0 auto;
        z-index: 10;
    }

    .hero-desktop .search-box {
        width: 100%;
        padding: 8px 10px 8px 20px;
        background: #ffffff;
        border-radius: 50px;
        display: flex;
        align-items: center;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
        gap: 12px;
        position: relative;
        z-index: 10;
        transition: box-shadow 0.3s ease;
    }

    .hero-desktop .search-box:focus-within {
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
    }

    .hero-desktop .search-box .input-group-custom {
        flex: 1;
        display: flex;
        align-items: center;
        position: relative;
    }

    .hero-desktop .search-box .input-group-custom i.search-icon {
        font-size: 18px;
        color: #94a3b8;
        margin-right: 12px;
    }

    .hero-desktop .search-box input.search-input-field {
        width: 100%;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        font-size: 16px;
        color: #1e293b;
        background: transparent;
        font-family: inherit;
        padding: 10px 0;
    }

    .hero-desktop .search-box input.search-input-field::placeholder {
        color: #94a3b8;
        font-size: 15px;
    }

    .hero-desktop .city {
        padding: 0 20px;
        border-left: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        align-items: center;
        color: #475569;
        font-size: 15px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        transition: color 0.2s;
    }

    .hero-desktop .city:hover {
        color: #0076ce;
    }

    .hero-desktop .city i {
        color: #0076ce;
    }

    .hero-desktop .search-box button.btn-search {
        padding: 0 34px;
        height: 48px;
        border: none;
        background: #0076CE;
        color: #ffffff !important;
        font-size: 15px;
        font-weight: 600;
        border-radius: 40px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(0, 118, 206, 0.3);
    }

    .hero-desktop .search-box button.btn-search:hover {
        background: #005FA5;
        box-shadow: 0 6px 18px rgba(0, 118, 206, 0.45);
        transform: translateY(-1px);
    }

    /* Selected Tags area */
    .hero-desktop .selected-tags-container {
        display: none;
    }
    .hero-desktop .selected-tags-container:not(:empty) {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 8px 16px;
        background: #ffffff;
        border-radius: 12px;
        margin-top: 8px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        border: 1px solid #e2e8f0;
        text-align: left;
    }

    /* Popular Searches */
    .hero-desktop .popular {
        margin-top: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .hero-desktop .popular span {
        font-size: 14px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
    }

    .hero-desktop .popular a {
        padding: 6px 16px;
        font-size: 13px;
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        text-decoration: none;
        transition: all 0.2s ease;
        backdrop-filter: blur(4px);
    }

    .hero-desktop .popular a:hover {
        background: #ffffff;
        color: #0076ce;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* Stats Section */
    .hero-desktop .stats {
        margin-top: 55px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 35px;
        flex-wrap: wrap;
    }

    .hero-desktop .stat-card {
        padding: 16px 28px;
        min-width: 170px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        transition: transform 0.2s ease;
    }

    .hero-desktop .stat-card:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.18);
    }

    .hero-desktop .stat-card h2 {
        font-size: 34px;
        font-weight: 800;
        margin: 0 0 2px 0;
        color: #ffffff;
        line-height: 1.1;
    }

    .hero-desktop .stat-card p {
        font-size: 13px;
        margin: 0;
        color: #e0eaff;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        font-weight: 600;
    }
}



/* --- FAQ Accordion Custom Styles --- */
.section-faq {
    background: #f8fafc;
}
.custom-faq-accordion .accordion-item {
    border: 1px solid #e2e8f0 !important;
    transition: all 0.2s ease;
}
.custom-faq-accordion .accordion-item:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05) !important;
}
.custom-faq-accordion .accordion-button {
    box-shadow: none !important;
}
.custom-faq-accordion .accordion-button:not(.collapsed) {
    background-color: #f0f7ff !important;
    color: #0076ce !important;
}
.custom-faq-accordion .accordion-button:focus {
    box-shadow: none !important;
    border-color: rgba(0, 118, 206, 0.25);
}

/* --- Reviews / Testimonials Section Styles --- */
.section-reviews {
    background: #ffffff;
    position: relative;
}

.review-slide-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}

.review-slide-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px -4px rgba(0, 118, 206, 0.12), 0 4px 12px rgba(0, 0, 0, 0.04);
    border-color: #bee3f8;
}

.review-slide-card .quote-watermark {
    position: absolute;
    right: 20px;
    top: 18px;
    font-size: 32px;
    color: #0076ce;
    opacity: 0.12;
    pointer-events: none;
    line-height: 1;
}

.review-stars {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    color: #f59e0b;
    font-size: 13.5px;
}

.review-comment {
    color: #475569;
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 14px 0 20px 0;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 90px;
}

.review-user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}

.review-user-avatar {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 15px;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.review-user-name {
    font-size: 15px;
    font-weight: 700;
    color: #002d51;
    margin-bottom: 2px;
    text-transform: capitalize;
}

.review-badge-verified {
    font-size: 11.5px;
    color: #16a34a;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.reviews-trust-pill {
    background: #f0f7ff;
    border: 1px solid #bae6fd;
    border-radius: 50px;
    padding: 6px 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    color: #0369a1;
    font-weight: 600;
}

/* ========================================================
   PREMIUM SEARCH AUTOCOMPLETE DROPDOWN (DESKTOP & MOBILE)
   ======================================================== */
.search-dropdown,
.hero-v2-search-card .search-dropdown,
#searchDropdownDesktop,
#searchDropdownMobile {
    position: absolute !important;
    top: calc(100% + 8px) !important;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    background: #ffffff !important;
    border-radius: 16px !important;
    box-shadow: 0 20px 45px rgba(0, 35, 70, 0.16), 0 6px 18px rgba(0, 0, 0, 0.04) !important;
    border: 1px solid #e2e8f0 !important;
    max-height: min(440px, 70vh) !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
    z-index: 99999999 !important;
    padding: 0 !important;
    text-align: left !important;
    transform: translateZ(0);
    animation: searchDropdownReveal 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes searchDropdownReveal {
    from { 
        opacity: 0; 
        transform: translateY(-8px) scale(0.99); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.hero,
.hero-desktop,
.hero-v2-wrapper {
    position: relative !important;
    z-index: 99999 !important;
    overflow: visible !important;
}

.hero .container,
.hero-container,
.search-banner,
.hero-v2-search-card {
    position: relative !important;
    z-index: 99999 !important;
    overflow: visible !important;
}

.popular,
.stats,
.hero-v2-popular {
    position: relative !important;
    z-index: 1 !important;
}

section:not(.hero):not(.hero-desktop):not(.hero-v2-wrapper),
.section-categories,
.section-concerns,
.features-section,
.blog-section,
.reviews-section,
.section-faq,
#categories-swiper-wrapper,
#categories-swiper {
    position: relative !important;
    z-index: 1 !important;
}

/* Custom Scrollbar */
.search-dropdown::-webkit-scrollbar {
    width: 6px;
}
.search-dropdown::-webkit-scrollbar-track {
    background: #f8fafc;
    border-radius: 10px;
}
.search-dropdown::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.search-dropdown::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Category Headers */
.search-category-header {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    color: #475569;
    background: #f8fafc;
    padding: 9px 18px;
    border-top: 1px solid #edf2f7;
    border-bottom: 1px solid #edf2f7;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 5;
}
.search-category-header:first-child {
    border-top: none;
    border-radius: 16px 16px 0 0;
}
.search-category-header .cat-title {
    display: flex;
    align-items: center;
    gap: 7px;
}
.search-category-header .cat-title i {
    font-size: 13px;
}
.search-category-header .search-cat-count {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    background: #e2e8f0;
    padding: 2px 8px;
    border-radius: 12px;
    letter-spacing: 0;
    text-transform: none;
}

/* Search Row Item */
.search-item {
    padding: 12px 18px;
    cursor: pointer;
    transition: all 0.18s ease;
    border-bottom: 1px solid #f1f5f9;
    border-left: 3px solid transparent;
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-align: left;
    background: #ffffff;
    gap: 14px;
}
.search-item:last-child {
    border-bottom: none;
}
.search-item:hover {
    background: #f0f7ff;
    border-left-color: #0076ce;
}
.search-item:hover .search-item-label {
    color: #005fa5;
}
.search-item:hover .search-row-arrow {
    transform: translateX(4px);
    color: #0076ce;
}

/* Avatar Icons */
.search-item-avatar {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
    transition: transform 0.2s ease;
}
.search-item:hover .search-item-avatar {
    transform: scale(1.05);
}
.avatar-test {
    background: #e0f2fe;
    color: #0284c7;
}
.avatar-package {
    background: #dcfce7;
    color: #16a34a;
}
.avatar-lab {
    background: #e0f2fe;
    color: #0369a1;
}
.avatar-category {
    background: #f3e8ff;
    color: #7c3aed;
}

/* Item Main Info */
.search-item-info {
    flex: 1;
    min-width: 0;
}

.search-item-label {
    font-size: 0.94rem;
    color: #0f172a;
    font-weight: 600;
    line-height: 1.35;
    display: block;
    word-break: break-word;
    transition: color 0.15s ease;
}

.search-meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}

.search-pill-meta {
    font-size: 11.5px;
    font-weight: 500;
    color: #475569;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.search-pill-meta.meta-green {
    background: #ecfdf5;
    color: #059669;
    font-weight: 600;
}
.search-pill-code {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 1px 6px;
    border-radius: 4px;
    font-family: monospace;
}

.search-item-hint {
    font-size: 0.8rem;
    color: #64748b;
    line-height: 1.3;
    display: block;
    margin-top: 2px;
}

/* Package Pricing in Dropdown */
.search-price-wrap {
    display: inline-flex;
    align-items: baseline;
    gap: 6px;
}
.search-offer-price {
    font-size: 13.5px;
    font-weight: 700;
    color: #059669;
}
.search-mrp-price {
    font-size: 11.5px;
    color: #94a3b8;
    text-decoration: line-through;
}

/* Highlighted Text */
.search-highlight {
    background-color: #fef08a;
    color: #854d0e;
    padding: 1px 4px;
    border-radius: 4px;
    font-weight: 700;
}

/* Right Badge & Arrow */
.search-item-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.search-badge {
    font-size: 0.72rem;
    padding: 4px 12px;
    border-radius: 50px;
    font-weight: 600;
    letter-spacing: 0.2px;
    white-space: nowrap;
}
.badge-test {
    background: #e0f2fe;
    color: #0284c7;
    border: 1px solid #bae6fd;
}
.badge-package {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}
.badge-lab {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
}
.badge-category {
    background: #f3e8ff;
    color: #7e22ce;
    border: 1px solid #e9d5ff;
}

.search-row-arrow {
    color: #cbd5e1;
    font-size: 12px;
    transition: all 0.18s ease;
}

.text-purple {
    color: #7c3aed !important;
}

/* Dropdown Footer (View all results) */
.search-dropdown-footer {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 11px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
    font-weight: 600;
    color: #0076ce;
    cursor: pointer;
    transition: all 0.2s ease;
    border-radius: 0 0 16px 16px;
    position: sticky;
    bottom: 0;
    z-index: 5;
}
.search-dropdown-footer:hover {
    background: #0076ce;
    color: #ffffff;
}

/* Loading & Empty States */
.search-loading-state {
    padding: 24px 20px;
    text-align: center;
    color: #0284c7;
    font-size: 13.5px;
    font-weight: 500;
}
.search-empty-state {
    padding: 32px 24px;
    text-align: center;
    color: #64748b;
}
.search-empty-icon {
    width: 48px;
    height: 48px;
    background: #f1f5f9;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 20px;
    margin-bottom: 12px;
}
.search-empty-title {
    font-size: 14.5px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
}
.search-empty-desc {
    font-size: 12.5px;
    color: #64748b;
    max-width: 360px;
    margin: 0 auto;
    line-height: 1.5;
}

/* Desktop Search Box focus effect */
.search-box {
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
    border: 1.5px solid transparent;
}
.search-box:focus-within {
    box-shadow: 0 16px 36px rgba(0, 118, 206, 0.2), 0 0 0 3px rgba(0, 118, 206, 0.15) !important;
    border-color: rgba(0, 118, 206, 0.4);
}

.hero-v2-search-card {
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
}
.hero-v2-search-card:focus-within {
    box-shadow: 0 16px 36px rgba(0, 118, 206, 0.2), 0 0 0 3px rgba(0, 118, 206, 0.15) !important;
    border-color: rgba(0, 118, 206, 0.4) !important;
}

@media (max-width: 768px) {
    .search-dropdown,
    .hero-v2-search-card .search-dropdown,
    #searchDropdownMobile {
        max-height: min(400px, 65vh) !important;
        border-radius: 16px !important;
    }
    .search-item {
        padding: 11px 15px;
        gap: 12px;
    }
    .search-item-avatar {
        width: 36px;
        height: 36px;
        min-width: 36px;
        font-size: 14px;
        border-radius: 10px;
    }
    .search-item-label {
        font-size: 0.91rem;
    }
    .search-badge {
        padding: 4px 10px;
        font-size: 0.7rem;
    }
}
</style>
@endsection
@section('content')
        <!-- DESKTOP HERO SECTION (OLD UI RESTORED & RESPONSIVE - DESKTOP ONLY) -->
        <section class="hero hero-desktop d-none d-md-block" style="position: relative !important; z-index: 100 !important; overflow: visible !important;">
            <div class="container hero-container" style="position: relative !important; z-index: 100 !important; overflow: visible !important;">
                <h1>Book Lab Tests &amp; Health Checkups</h1>
                <p class="hero-subtitle">Get accurate results with fast and reliable service</p>

                <div class="search-banner" style="position: relative !important; z-index: 500 !important; overflow: visible !important;">
                    <div class="search-box">
                        <div class="input-group-custom">
                            <i class="fa fa-search search-icon"></i>
                            <input type="text" id="searchInputDesktop" class="search-input-field" placeholder="Search for tests, profiles or health packages" autocomplete="off">
                        </div>
                        <div class="city" data-bs-toggle="modal" data-bs-target="#locationModal" title="Select City">
                            <i class="fa-solid fa-location-dot"></i> <span class="heroCityName">Delhi</span>
                        </div>
                        <button type="button" id="searchBtnDesktop" class="btn-search">Search</button>
                    </div>
                    <div id="selectedTagsDesktop" class="selected-tags-container"></div>
                    <div id="searchDropdownDesktop" class="search-dropdown d-none"></div>
                </div>

                <div class="popular" style="position: relative; z-index: 1;">
                    <span>Popular Searches:</span>
                    @if(isset($popularSearches) && $popularSearches->count() > 0)
                        @foreach($popularSearches as $item)
                            <a href="{{ route('home.search') }}?{{ $item['type'] === 'package' ? 'packages=' . $item['id'] . '&items=' . urlencode($item['name']) : 'items=' . urlencode($item['name']) }}"
                               onclick="event.preventDefault(); goToPopularSearch('{{ addslashes($item['name']) }}', '{{ $item['type'] }}', {{ $item['id'] }});">
                                {{ $item['name'] }}
                            </a>
                        @endforeach
                    @else
                        <a href="{{ route('home.search') }}?items=CBC" onclick="event.preventDefault(); goToPopularSearch('CBC', 'test');">Complete Blood Count (CBC)</a>
                        <a href="{{ route('home.search') }}?items=Thyroid" onclick="event.preventDefault(); goToPopularSearch('Thyroid', 'test');">Thyroid Profile</a>
                        <a href="{{ route('home.search') }}?items=Lipid" onclick="event.preventDefault(); goToPopularSearch('Lipid', 'test');">Lipid Profile</a>
                        <a href="{{ route('home.search') }}?items=Diabetes" onclick="event.preventDefault(); goToPopularSearch('Diabetes', 'test');">Diabetes Screening</a>
                        <a href="{{ route('home.search') }}?items=Vitamin" onclick="event.preventDefault(); goToPopularSearch('Vitamin', 'test');">Vitamin D</a>
                        <a href="{{ route('home.search') }}?items=Liver" onclick="event.preventDefault(); goToPopularSearch('Liver', 'test');">Liver Function Test</a>
                    @endif
                </div>

                <div class="stats" style="position: relative; z-index: 1;">
                    <div class="stat-card">
                        <h2>4.5M+</h2>
                        <p>Tests Done</p>
                    </div>
                    <div class="stat-card">
                        <h2>250+</h2>
                        <p>Test Centers</p>
                    </div>
                    <div class="stat-card">
                        <h2>3000+</h2>
                        <p>Tests Available</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- MOBILE HERO SECTION (NEW MOBILE UI - MOBILE ONLY) -->
        <section class="hero-v2-wrapper d-block d-md-none" style="position: relative !important; z-index: 100 !important; overflow: visible !important;">
            <div class="container px-2 px-sm-3" style="position: relative !important; z-index: 100 !important; overflow: visible !important;">
                
                <!-- PROMO BANNER CARD (TOP) -->
                <div class="hero-v2-promo-card">
                    <div class="promo-left">
                        <h2 class="promo-title">Complete Health<br>Checkups</h2>
                        <p class="promo-subtitle">Because Prevention<br>Is Better Than Cure</p>
                        <a href="{{ route('packages.index') }}" class="promo-btn">View Packages <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
                    </div>
                    <div class="promo-right">
                        <div class="promo-burst">
                            <span>Healthy<br>Families<br>Happier<br>Lives</span>
                            <i class="fa-solid fa-heart"></i>
                        </div>
                        <img src="{{ asset('frontend/family_health_transparent.png') }}" alt="Family Health Checkups" class="promo-img">
                    </div>
                </div>

                <!-- FLOATING SEARCH CARD (BOTTOM) -->
                <div class="hero-v2-search-card" style="position: relative !important; z-index: 500 !important; overflow: visible !important;">
                    <div class="hero-v2-search-input-row">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>
                        <input type="text" id="searchInputMobile" class="search-input-field" placeholder="Search for tests, packages, profiles..." autocomplete="off">
                        <i class="fa-solid fa-microphone ms-2 mic-btn" id="voiceSearchBtnMobile" title="Voice Search"></i>
                    </div>
                    
                    <div id="selectedTagsMobile" class="selected-tags-container w-100" style="display: none;"></div>

                    <div class="hero-v2-search-bottom-row">
                        <div class="hero-v2-location-row">
                            <div class="loc-left" data-bs-toggle="modal" data-bs-target="#locationModal" style="cursor: pointer;">
                                <i class="fa-solid fa-location-dot"></i> <span class="heroCityName">Delhi</span>
                            </div>
                            <span class="loc-divider">|</span>
                            <a href="javascript:void(0)" class="change-loc" data-bs-toggle="modal" data-bs-target="#locationModal">Change Location <i class="fa-solid fa-chevron-right ms-1"></i></a>
                        </div>
                        
                        <button type="button" id="searchBtnMobile" class="hero-v2-search-btn">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                        </button>
                    </div>

                    <!-- MOBILE SEARCH DROPDOWN (Direct child of search card) -->
                    <div id="searchDropdownMobile" class="search-dropdown d-none"></div>
                </div>

                <!-- 3 MOBILE QUICK ACTION CIRCLE BUTTONS (MATCHING ATTACHMENT) -->
                <div class="hero-mobile-quick-actions">
                    <a href="{{ route('tests.index') }}" class="quick-action-item">
                        <div class="quick-action-icon lab-tests-icon">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <span class="quick-action-label">Lab Tests</span>
                    </a>
                    <a href="{{ route('packages.index') }}" class="quick-action-item">
                        <div class="quick-action-icon health-packages-icon">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <span class="quick-action-label">Health Packages</span>
                    </a>
                    <a href="{{ route('tests.index', ['department' => [1]]) }}" class="quick-action-item">
                        <div class="quick-action-icon mri-scan-icon">
                            <div class="purple-scan-box">
                                <span class="scan-top">±</span>
                                <span class="scan-bot">TPX</span>
                            </div>
                        </div>
                        <span class="quick-action-label">MRI / CT / X-Ray</span>
                    </a>
                </div>

            </div>
        </section>
<!-- Mobile Subheader Contact Icons -->

        <!-- HEALTH CATEGORIES SECTION -->
        <section class="section-categories" style="position: relative !important; z-index: 1 !important;">
            <div class="container">
                <div class="section-title-block" style="text-align: center; margin-bottom: 40px;">
                    <h2>Book Tests by Health Categories</h2>
                    <p>Choose from our comprehensive range of health tests</p>
                </div>

                @php
                    $iconMap = [
                        'cardiac' => ['icon' => 'fa-heart', 'class' => 'c-cardiac'],
                        'heart' => ['icon' => 'fa-heart', 'class' => 'c-cardiac'],
                        'diabetes' => ['icon' => 'fa-heart-pulse', 'class' => 'c-diabetes'],
                        'diabetic' => ['icon' => 'fa-heart-pulse', 'class' => 'c-diabetes'],
                        'blood' => ['icon' => 'fa-droplet', 'class' => 'c-blood'],
                        'bone' => ['icon' => 'fa-bone', 'class' => 'c-bone'],
                        'arthritis' => ['icon' => 'fa-bone', 'class' => 'c-bone'],
                        'thyroid' => ['icon' => 'fa-brain', 'class' => 'c-thyroid'],
                        'brain' => ['icon' => 'fa-brain', 'class' => 'c-thyroid'],
                        'full body' => ['icon' => 'fa-stethoscope', 'class' => 'c-fullbody'],
                        'fever' => ['icon' => 'fa-temperature-three-quarters', 'class' => 'c-fever'],
                        'women' => ['icon' => 'fa-baby', 'class' => 'c-women'],
                        'pregnancy' => ['icon' => 'fa-baby', 'class' => 'c-women'],
                        'pcod' => ['icon' => 'fa-baby', 'class' => 'c-women'],
                        'eye' => ['icon' => 'fa-eye', 'class' => 'c-eye'],
                    ];
                @endphp

                <div class="swiper-container-wrapper" id="categories-swiper-wrapper">
                    <div class="swiper" id="categories-swiper">
                        <div class="swiper-wrapper">
                        @foreach($categories as $cat)
                            @php
                                $lowerName = strtolower($cat->category_name);
                                $matchedIcon = 'fa-notes-medical';
                                $matchedClass = 'c-blood';
                                
                                foreach ($iconMap as $key => $val) {
                                    if (str_contains($lowerName, $key)) {
                                        $matchedIcon = $val['icon'];
                                        $matchedClass = $val['class'];
                                        break;
                                    }
                                }
                            @endphp
                            <div class="swiper-slide category-card" 
                                 data-category-id="{{ $cat->id }}"
                                 data-category-name="{{ $cat->category_name }}"
                                 onclick="window.location.href='{{ route('packages.index') }}?category[]={{ $cat->id }}'" 
                                 style="cursor: pointer;">
                                 <div class="icon-circle {{ $matchedClass }}" style="display: flex; align-items: center; justify-content: center; overflow: hidden; background: none; border: none;">
                                    @if($cat->image)
                                        <img src="{{ asset('public/storage/' . $cat->image) }}" alt="{{ $cat->category_name }}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">
                                    @else
                                        <i class="fa-solid {{ $matchedIcon }}"></i>
                                    @endif
                                 </div>
                                 <span class="category-name">{{ $cat->category_name }}</span>
                            </div>
                        @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                @if($categories->count() > 6)
                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnToggleCategories" onclick="toggleMobileCards('categories-swiper-wrapper', this, 'Categories')">
                        <span>View More Categories</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
                @endif

            </div>
        </section>

        <!-- SEARCH BY HEALTH CONCERNS SECTION -->
        <section class="section-concerns">
            <div class="container">
                <div class="section-title-block" style="text-align: center; margin-bottom: 25px;">
                    <h2>Search by Health Concerns</h2>
                    <p>Explore Pathology &amp; Radiology diagnostic concerns tailored for your health</p>
                </div>

                @php
                    $allConcerns = $healthConcerns ?? collect();
                    $pathologyConcerns = $allConcerns->filter(function($c) {
                        return empty($c->category) || strcasecmp($c->category, 'Pathology') === 0;
                    });
                    $radiologyConcerns = $allConcerns->filter(function($c) {
                        return strcasecmp($c->category, 'Radiology') === 0;
                    });

                    $concernIconMap = [
                        'infertility' => 'fa-seedling',
                        'allergy' => 'fa-virus',
                        'liver' => 'fa-face-frown',
                        'heart' => 'fa-heart-pulse',
                        'cardiac' => 'fa-heart-pulse',
                        'lungs' => 'fa-lungs',
                        'chest' => 'fa-lungs',
                        'kidney' => 'fa-shield-virus',
                        'renal' => 'fa-shield-virus',
                        'thyroid' => 'fa-user-doctor',
                        'diabetes' => 'fa-droplet',
                        'sugar' => 'fa-droplet',
                        'blood' => 'fa-droplet',
                        'bone' => 'fa-bone',
                        'joint' => 'fa-bone',
                        'fever' => 'fa-temperature-high',
                        'cold' => 'fa-head-side-cough',
                        'flu' => 'fa-head-side-cough',
                        'stomach' => 'fa-pills',
                        'acid' => 'fa-flask',
                        'gastric' => 'fa-pills',
                        'cancer' => 'fa-ribbon',
                        'mri' => 'fa-magnet',
                        'ct' => 'fa-circle-radiation',
                        'x-ray' => 'fa-x-ray',
                        'xray' => 'fa-x-ray',
                        'ultrasound' => 'fa-wave-square',
                        'sonography' => 'fa-wave-square',
                        'scan' => 'fa-x-ray',
                    ];
                @endphp

                <!-- Category Switcher Tabs -->
                <div class="concern-category-tabs">
                    <button type="button" class="concern-tab-btn active" data-category="all" onclick="switchConcernCategory('all', this)">
                        <i class="fa-solid fa-layer-group"></i> All Concerns
                        <span class="concern-tab-badge">{{ $allConcerns->count() }}</span>
                    </button>
                    <button type="button" class="concern-tab-btn" data-category="pathology" onclick="switchConcernCategory('pathology', this)">
                        <i class="fa-solid fa-microscope text-primary"></i> Pathology
                        <span class="concern-tab-badge">{{ $pathologyConcerns->count() }}</span>
                    </button>
                    <button type="button" class="concern-tab-btn" data-category="radiology" onclick="switchConcernCategory('radiology', this)">
                        <i class="fa-solid fa-x-ray text-warning"></i> Radiology
                        <span class="concern-tab-badge">{{ $radiologyConcerns->count() }}</span>
                    </button>
                </div>

                <!-- ALL CONCERNS TAB WRAPPER -->
                <div class="swiper-container-wrapper concern-swiper-wrapper-tab mt-2" id="concerns-all-swiper-wrapper">
                    <div class="swiper" id="concerns-all-swiper">
                        <div class="swiper-wrapper">
                        @forelse($allConcerns as $concern)
                            @php
                                $lowerName = strtolower($concern->name);
                                $matchedIcon = ($concern->category === 'Radiology') ? 'fa-x-ray' : 'fa-microscope';
                                foreach ($concernIconMap as $key => $icon) {
                                    if (str_contains($lowerName, $key)) {
                                        $matchedIcon = $icon;
                                        break;
                                    }
                                }
                            @endphp
                            <div class="swiper-slide">
                                <div class="concern-item text-center" onclick="window.location.href='{{ route('tests.index') }}?health_concern[]={{ $concern->id }}&health_concern_name={{ urlencode($concern->name) }}'" style="cursor: pointer;">
                                    <div class="concern-circle">
                                        @if($concern->image)
                                            <img src="{{ asset('storage/' . $concern->image) }}" alt="{{ $concern->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <i class="fa-solid {{ $matchedIcon }}"></i>
                                        @endif
                                    </div>
                                    <span class="concern-name">{{ $concern->name }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center w-100 py-4 text-muted">No health concerns found</div>
                        @endforelse
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                <!-- PATHOLOGY CONCERNS TAB WRAPPER -->
                <div class="swiper-container-wrapper concern-swiper-wrapper-tab mt-2 d-none" id="concerns-pathology-swiper-wrapper">
                    <div class="swiper" id="concerns-pathology-swiper">
                        <div class="swiper-wrapper">
                        @forelse($pathologyConcerns as $concern)
                            @php
                                $lowerName = strtolower($concern->name);
                                $matchedIcon = 'fa-microscope';
                                foreach ($concernIconMap as $key => $icon) {
                                    if (str_contains($lowerName, $key)) {
                                        $matchedIcon = $icon;
                                        break;
                                    }
                                }
                            @endphp
                            <div class="swiper-slide">
                                <div class="concern-item text-center" onclick="window.location.href='{{ route('tests.index') }}?health_concern[]={{ $concern->id }}&health_concern_name={{ urlencode($concern->name) }}'" style="cursor: pointer;">
                                    <div class="concern-circle">
                                        @if($concern->image)
                                            <img src="{{ asset('storage/' . $concern->image) }}" alt="{{ $concern->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <i class="fa-solid {{ $matchedIcon }}"></i>
                                        @endif
                                    </div>
                                    <span class="concern-name">{{ $concern->name }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center w-100 py-4 text-muted">No Pathology concerns found</div>
                        @endforelse
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                <!-- RADIOLOGY CONCERNS TAB WRAPPER -->
                <div class="swiper-container-wrapper concern-swiper-wrapper-tab mt-2 d-none" id="concerns-radiology-swiper-wrapper">
                    <div class="swiper" id="concerns-radiology-swiper">
                        <div class="swiper-wrapper">
                        @forelse($radiologyConcerns as $concern)
                            @php
                                $lowerName = strtolower($concern->name);
                                $matchedIcon = 'fa-x-ray';
                                foreach ($concernIconMap as $key => $icon) {
                                    if (str_contains($lowerName, $key)) {
                                        $matchedIcon = $icon;
                                        break;
                                    }
                                }
                            @endphp
                            <div class="swiper-slide">
                                <div class="concern-item text-center" onclick="window.location.href='{{ route('tests.index') }}?health_concern[]={{ $concern->id }}&health_concern_name={{ urlencode($concern->name) }}'" style="cursor: pointer;">
                                    <div class="concern-circle">
                                        @if($concern->image)
                                            <img src="{{ asset('storage/' . $concern->image) }}" alt="{{ $concern->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <i class="fa-solid {{ $matchedIcon }}"></i>
                                        @endif
                                    </div>
                                    <span class="concern-name">{{ $concern->name }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center w-100 py-4 text-muted">No Radiology concerns found</div>
                        @endforelse
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                @if($allConcerns->count() > 6)
                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnToggleConcerns" onclick="toggleMobileConcerns(this)">
                        <span>View More Concerns</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
                @endif
            </div>
        </section>

        <!-- POPULAR TESTS SECTION -->
        <section class="section-popular" style="background-color: white;">
            <div class="container">
                <div class="section-header-flex">
                    <div class="section-title-block">
                        <h2>Popular Tests</h2>
                        <p>Most booked diagnostic tests</p>
                    </div>
                    <a href="{{ route('tests.index') }}" class="view-all-btn-outline">
                        <span>View All Tests</span> <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="swiper-container-wrapper mt-4" id="tests-swiper-wrapper">
                    <div class="swiper" id="tests-swiper">
                        <div class="swiper-wrapper">
                        @foreach($tests as $test)
                            @php
                                $activeMappings = $test->labTestMappings;
                                $lowestPriceMapping = $activeMappings->sortBy('offer_price')->first();
                                $minPrice = $lowestPriceMapping ? $lowestPriceMapping->offer_price : 0;
                                $mrpPrice = $lowestPriceMapping ? $lowestPriceMapping->mrp_price : 0;
                                $discount = ($mrpPrice > 0 && $minPrice > 0 && $mrpPrice > $minPrice) ? round((($mrpPrice - $minPrice) / $mrpPrice) * 100) : 0;
                                $reportTime = $lowestPriceMapping ? $lowestPriceMapping->reporting_time : 'N/A';
                                $paramsCount = is_array($test->including_parameter) ? count($test->including_parameter) : 1;
                            @endphp
                            <div class="swiper-slide test-card">
                                <div class="test-card-body">
                                    <div class="card-top">
                                        <h3 class="test-title"><a href="{{ route('test.show', $test->id) }}" style="color: inherit; text-decoration: none;">{{ $test->test_name }}</a></h3>
                                        @if($discount > 0)
                                             <span class="discount-badge">{{ $discount }}% OFF</span>
                                        @endif
                                    </div>
                                    <p class="test-desc">{!! Str::limit(strip_tags($test->test_description), 70) !!}</p>
                                    <div class="meta-info">
                                        <div class="meta-item"><i class="fa-solid fa-flask"></i> {{ $paramsCount }} parameters</div>
                                        <div class="meta-item"><i class="fa-regular fa-clock"></i> {{ $reportTime }}</div>
                                    </div>
                                </div>
                                <div class="test-card-footer mt-auto pt-3 border-top w-100">
                                    <div class="price-row mb-3">
                                        <span class="current-price">₹{{ number_format($minPrice) }}</span>
                                        @if($mrpPrice > $minPrice)
                                            <span class="original-price">₹{{ number_format($mrpPrice) }}</span>
                                        @endif
                                    </div>
                                    <button type="button" 
                                            onclick="toggleItemSelection({{ $test->id }}, '{{ addslashes($test->test_name) }}', 'test')" 
                                            class="add-to-cart-btn card-action-btn w-100 text-center d-block border-0" 
                                            data-selection-id="{{ $test->id }}" 
                                            data-selection-type="test" 
                                            data-default-text="<i class='fa-solid fa-cart-shopping'></i> Add to Cart" 
                                            style="outline:none;">
                                        <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                @if($tests->count() > 3)
                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnToggleTests" onclick="toggleMobileCards('tests-swiper-wrapper', this, 'Tests')">
                        <span>View More Tests</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
                @endif
            </div>
        </section>

        <section class="packages-section">
            <div class="container">
                <div class="section-header-flex">
                    <div class="section-title-block">
                        <h2>Health Packages</h2>
                        <p>Comprehensive health checkup packages at best
                            prices</p>
                    </div>
                    <a href="{{ route('packages.index') }}" class="view-all-btn-outline">
                        <span>View All Packages</span> <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

                <div class="swiper-container-wrapper mt-4" id="packages-swiper-wrapper">
                    <div class="swiper" id="packages-swiper">
                        <div class="swiper-wrapper">
                        @foreach($packages as $package)
                            @php
                                $testIds = is_string($package->test_ids) ? json_decode($package->test_ids, true) : (array)$package->test_ids;
                                $includedTests = \App\Models\Test::whereIn('id', $testIds ?? [])->get();
                                
                                $activeMappings = $package->packageMappings;
                                $lowestPriceMapping = $activeMappings->sortBy('offer_price')->first();
                                $minPrice = $lowestPriceMapping ? $lowestPriceMapping->offer_price : $package->offer_price;
                                $mrpPrice = $lowestPriceMapping ? $lowestPriceMapping->mrp_price : $package->mrp_price;
                                $discount = ($mrpPrice > 0 && $minPrice > 0 && $mrpPrice > $minPrice) ? round((($mrpPrice - $minPrice) / $mrpPrice) * 100) : 0;
                                
                                $paramsCount = max($package->total_parameter, 1);
                                $reportingTime = $lowestPriceMapping ? $lowestPriceMapping->reporting_time : $package->reporting_time;
                            @endphp
                            <div class="swiper-slide package-card {{ $loop->iteration == 2 ? 'popular-pack' : '' }}">
                                @if($loop->iteration == 2)
                                    <span class="popular-tag">Most Popular</span>
                                @endif
                                @if($discount > 0)
                                    <span class="pack-badge">{{ $discount }}% OFF</span>
                                @endif
                                <div class="package-card-body">
                                    <h3><a href="{{ route('package.details', $package->id) }}" style="color: inherit; text-decoration: none;">{{ $package->package_name }}</a></h3>
                                    <p class="pack-desc">{!! Str::limit(strip_tags($package->description), 60) !!}</p>
                                    <div class="pack-meta">
                                        <span><i class="fa-regular fa-circle-check"></i>
                                            {{ $paramsCount }} parameters</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $reportingTime ?? '24 hours' }}</span>
                                    </div>
                                    <div class="pack-target">
                                        <i class="fa-solid fa-users"></i> Adults & Seniors
                                    </div>
                                    <div class="pack-includes">
                                        <div>
                                            <h4>INCLUDES:</h4>
                                            <ul>
                                                @forelse($includedTests->take(3) as $incTest)
                                                    <li><i class="fa-regular fa-circle-check text-success"></i>
                                                        <span class="text-truncate">{{ Str::limit($incTest->test_name, 28) }}</span>
                                                    </li>
                                                @empty
                                                    <li class="text-muted"><i class="fa-solid fa-circle-info text-secondary"></i> Comprehensive Health Profile</li>
                                                @endforelse
                                            </ul>
                                        </div>
                                        <div class="pack-view-more-wrap">
                                            @if($includedTests->count() > 3)
                                                <a href="{{ route('package.details', $package->id) }}" class="view-more-includes-link">
                                                    +{{ $includedTests->count() - 3 }} more <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('package.details', $package->id) }}" class="view-more-includes-link">
                                                    View Details <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                    <div class="package-card-footer mt-auto pt-3 border-top w-100">
                                        @if($minPrice > 0)
                                            <div class="price-row mb-3">
                                                <span class="current-price">₹{{ number_format($minPrice ?? 0) }}</span>
                                                @if(($mrpPrice ?? 0) > ($minPrice ?? 0))
                                                    <span class="original-price">₹{{ number_format($mrpPrice ?? 0) }}</span>
                                                @endif
                                            </div>
                                        @endif
                                        <button type="button" 
                                                onclick="toggleItemSelection({{ $package->id }}, '{{ addslashes($package->package_name) }}', 'package')" 
                                                class="add-to-cart-btn card-action-btn text-center d-block border-0 w-100" 
                                                data-selection-id="{{ $package->id }}" 
                                                data-selection-type="package" 
                                                data-default-text="<i class='fa-solid fa-cart-shopping'></i> Add to Cart" 
                                                style="outline:none;">
                                            <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                                        </button>
                                    </div>
                            </div>
                        @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                @if($packages->count() > 3)
                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnTogglePackages" onclick="toggleMobileCards('packages-swiper-wrapper', this, 'Packages')">
                        <span>View More Packages</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
                @endif
            </div>
        </section>

        <!-- WHY CHOOSE US SECTION -->
        <section class="features-section">
            <div class="container">
                <div class="section-title-block">
                    <h2>Why Choose PS PathLab?</h2>
                    <p>Trusted by millions for accurate and reliable
                        diagnostics</p>
                </div>

                <div class="swiper-container-wrapper mt-4" id="features-swiper-wrapper">
                    <div class="swiper" id="features-swiper">
                        <div class="swiper-wrapper">
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="feat-content">
                                <h3>NABL Certified</h3>
                                <p>All our labs are NABL and CAP certified for
                                    quality assurance</p>
                            </div>
                        </div>
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-solid fa-house-chimney"></i></div>
                            <div class="feat-content">
                                <h3>Home Sample Collection</h3>
                                <p>Free sample collection from the comfort of your
                                    home</p>
                            </div>
                        </div>
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-regular fa-clock"></i></div>
                            <div class="feat-content">
                                <h3>Fast Reports</h3>
                                <p>Quick turnaround time with accurate results</p>
                            </div>
                        </div>
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-solid fa-user-doctor"></i></div>
                            <div class="feat-content">
                                <h3>Expert Team</h3>
                                <p>Experienced pathologists and lab technicians</p>
                            </div>
                        </div>
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-solid fa-microscope"></i></div>
                            <div class="feat-content">
                                <h3>Advanced Technology</h3>
                                <p>State-of-the-art equipment for precise
                                    testing</p>
                            </div>
                        </div>
                        <div class="swiper-slide feature-item-card">
                            <div class="feat-icon-box"><i class="fa-regular fa-file-lines"></i></div>
                            <div class="feat-content">
                                <h3>Digital Reports</h3>
                                <p>Access reports online anytime, anywhere</p>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>

                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnToggleFeatures" onclick="toggleMobileCards('features-swiper-wrapper', this, 'Features')">
                        <span>View More Features</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
            </div>
        </section>

        <!-- LATEST HEALTH ARTICLES -->
        @if($blogs->count() > 0)
        <section class="blog-section" style="padding: 60px 0; background-color: #f8fafc;">
            <div class="container">
                <div class="section-title-block" style="text-align: center; margin-bottom: 40px;">
                    <h2 style="font-size: 2.2rem; color: #002d51; margin-bottom: 10px; font-weight: 700;">Latest Health Articles</h2>
                    <p style="color: #64748b; font-size: 1.1rem;">Insights and tips for a healthier lifestyle</p>
                </div>

                <div class="swiper-container-wrapper mt-4" id="blog-swiper-wrapper">
                    <div class="swiper" id="blog-swiper">
                        <div class="swiper-wrapper">
                        @foreach($blogs as $blog)
                        
                            <article class="swiper-slide blog-card">
                                <div class="card-visual" style="background-image: url('{{ $blog->image ? asset('storage/' . $blog->image) : asset('frontend/images/default-blog.jpg') }}'); background-color: #e2f1ff;">
                                    @if(!$blog->image)
                                        <i class="fa-solid fa-file-medical text-primary"></i>
                                    @endif
                                </div>
                                <div class="blog-card-body">
                                    <h3>
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-decoration-none" style="color: #002d51;">
                                             {{ Str::limit($blog->title, 50) }}
                                        </a>
                                    </h3>
                                    <p>{!! Str::limit(strip_tags($blog->description), 90) !!}</p>
                                    <div class="meta-info">
                                        <span><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($blog->posting_date)->format('M d, Y') }}</span>
                                    </div>
                                    <a href="{{ route('blogs.show', $blog->slug) }}" class="card-footer-link" style="color: #005691;">
                                        Read More <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
                
                @if($blogs->count() > 3)
                <div class="text-center mt-4 d-block d-md-none">
                    <button type="button" class="btn-toggle-view-more" id="btnToggleBlogs" onclick="toggleMobileCards('blog-swiper-wrapper', this, 'Articles')">
                        <span>View More Articles</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>
                </div>
                @endif
            </div>
        </section>
        @endif

        <!-- FAQ SECTION -->
        <section class="section-faq py-5" style="background: #f8fafc;">
            <div class="container" style="max-width: 960px;">
                <div class="section-title-block text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Got Questions?</span>
                    <h2 class="fw-bold" style="color: #002d51; font-size: 2rem;">Frequently Asked Questions</h2>
                    <p class="text-muted" style="font-size: 0.98rem;">Find quick answers to common queries about test bookings, home sample collection, and reports.</p>
                </div>

                @php
                    $defaultFaqs = [
                        [
                            'question' => 'How do I book a lab test or health package online?',
                            'answer' => 'Booking is simple! Search for your required test or health package using the search bar, click "Book Now" or "Add to Cart", choose your preferred date and time slot, enter your address for sample collection, and proceed to checkout.'
                        ],
                        [
                            'question' => 'How is the home sample collection conducted?',
                            'answer' => 'A trained and certified phlebotomist visits your doorstep at your selected time slot. They follow strict sterile protocols, use single-use sealed vacutainers, and safely transport samples in temperature-controlled bags.'
                        ],
                        [
                            'question' => 'When and how will I receive my test reports?',
                            'answer' => 'Most routine blood and urine test reports are delivered within 6 to 24 hours. You will receive an SMS and WhatsApp alert with a secure download link, and you can also download them anytime from your Patient Account.'
                        ],
                        [
                            'question' => 'Do I need to fast before taking a blood test?',
                            'answer' => 'Certain tests like Fasting Blood Sugar (FBS), Lipid Profile, and Complete Health Checkups require 8 to 12 hours of overnight fasting. Drinking plain water is usually permitted. Specific fasting instructions are detailed on each test page.'
                        ],
                        [
                            'question' => 'Are PS Pathlab test reports NABL accredited and accepted by doctors?',
                            'answer' => 'Yes, 100%! All tests are processed in our NABL-accredited and ISO-certified high-precision laboratories under the supervision of qualified pathologists and MD doctors. Our reports are accepted nationwide.'
                        ],
                        [
                            'question' => 'How can I track the live status of my sample or report?',
                            'answer' => 'You can click on the "Track Order" link in the top menu or log in to your Patient Account using your mobile number and OTP to view the live status of sample collection, processing, and report generation.'
                        ],
                        [
                            'question' => 'What safety and hygiene measures are followed during sample collection?',
                            'answer' => 'Our phlebotomists wear fresh gloves, masks, and sanitization gear for every visit. We use 100% sterile, single-use needle kits and barcoded vacutainers to ensure zero cross-contamination and accurate patient identification.'
                        ]
                    ];

                    $faqList = (isset($faqs) && count($faqs) > 0) ? $faqs : $defaultFaqs;
                    $initialFaqCount = 5;
                @endphp

                <div class="accordion custom-faq-accordion" id="homeFaqAccordion">
                    @foreach($faqList as $idx => $item)
                        @php
                            $q = is_array($item) ? $item['question'] : $item->question;
                            $a = is_array($item) ? $item['answer'] : $item->answer;
                            $isFirst = ($idx === 0);
                            $isExtra = ($idx >= $initialFaqCount);
                        @endphp
                        <div class="accordion-item mb-3 border-0 shadow-sm rounded-3 overflow-hidden {{ $isExtra ? 'faq-hidden-item' : '' }}" style="{{ $isExtra ? 'display: none;' : '' }}">
                            <h2 class="accordion-header" id="faqHeading{{ $idx }}">
                                <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }} fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $idx }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $idx }}" style="background: #ffffff; color: #002d51; font-size: 1.02rem; padding: 18px 22px;">
                                    <i class="fa-regular fa-circle-question text-primary me-2"></i> {{ $q }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $idx }}" class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}" aria-labelledby="faqHeading{{ $idx }}" data-bs-parent="#homeFaqAccordion">
                                <div class="accordion-body text-secondary" style="font-size: 0.95rem; line-height: 1.6; background: #ffffff; padding: 0 22px 20px 22px; border-top: 1px solid #f1f5f9;">
                                    {!! $a !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mt-4">
                    @if(count($faqList) > $initialFaqCount)
                        <button type="button" id="btnToggleFaqs" class="btn-toggle-view-more" onclick="toggleHomeFaqs()">
                            <span>View More FAQs</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>
                        </button>
                    @endif
                    <a href="{{ route('faq') }}" class="faq-all-link-btn">
                        <span>All FAQs Page</span> <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- PATIENT REVIEWS / TESTIMONIALS SECTION (BELOW FAQ) -->
        <section class="section-reviews py-5" style="background: #ffffff;">
            <div class="container">
                <div class="section-title-block text-center mb-4">
                    <div class="d-flex justify-content-center mb-2">
                        <span class="reviews-trust-pill">
                            <i class="fa-solid fa-star text-warning"></i> 4.9 / 5 Rating &bull; Trusted by 5,000+ Happy Patients
                        </span>
                    </div>
                    <h2 class="fw-bold" style="color: #002d51; font-size: 2rem;">What Our Patients Say</h2>
                    <p class="text-muted mx-auto" style="font-size: 0.98rem; max-width: 640px;">
                        Read real stories and verified experiences from patients who trust PS PathLab for precise lab tests and compassionate care.
                    </p>
                </div>

                @php
                    $avatarColors = [
                        'linear-gradient(135deg, #0076ce 0%, #004d88 100%)',
                        'linear-gradient(135deg, #0d9488 0%, #0f766e 100%)',
                        'linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%)',
                        'linear-gradient(135deg, #ea580c 0%, #c2410c 100%)',
                        'linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%)',
                        'linear-gradient(135deg, #059669 0%, #047857 100%)',
                        'linear-gradient(135deg, #db2777 0%, #be185d 100%)',
                        'linear-gradient(135deg, #4f46e5 0%, #3730a3 100%)',
                    ];

                    $defaultReviews = [
                        [
                            'review_by' => 'Rashika Sharma',
                            'rating' => 5,
                            'message' => 'I have a very good experience with PS PathLab. The phlebotomist arrived right on time for home sample collection and the staff was extremely cooperative. Received my accurate test reports within 8 hours!',
                            'created_at' => now()->subDays(2)
                        ],
                        [
                            'review_by' => 'Dr. Harshita Verma',
                            'rating' => 5,
                            'message' => 'Great experience, knowledgeable and polite staff. Highly recommend PS PathLab for routine blood tests and full body health packages. The online report tracking was seamless.',
                            'created_at' => now()->subDays(5)
                        ],
                        [
                            'review_by' => 'Kamal Kapoor',
                            'rating' => 5,
                            'message' => 'Super fast results, got my reports online on WhatsApp and SMS. The painless sample collection process was commendable. Very satisfied with PS PathLab service!',
                            'created_at' => now()->subDays(8)
                        ],
                        [
                            'review_by' => 'Ananya Sen',
                            'rating' => 5,
                            'message' => 'Booked the Comprehensive Health Package for my parents. The home collection technician took great care and followed sterile protocols. Excellent customer support as well.',
                            'created_at' => now()->subDays(12)
                        ],
                        [
                            'review_by' => 'Vikram Malhotra',
                            'rating' => 5,
                            'message' => 'NABL accredited quality at very affordable pricing compared to other labs. The barcoded samples gave complete peace of mind. Will definitely book again.',
                            'created_at' => now()->subDays(15)
                        ],
                        [
                            'review_by' => 'Pooja Iyer',
                            'rating' => 5,
                            'message' => 'Booked a Thyroid and Vitamin D test online. The entire booking to report generation workflow was extremely smooth and hassle-free.',
                            'created_at' => now()->subDays(20)
                        ]
                    ];

                    $reviewsList = (isset($reviews) && count($reviews) > 0) ? $reviews : $defaultReviews;
                @endphp

                <div class="swiper-container-wrapper mt-3" id="reviews-swiper-wrapper">
                    <div class="swiper" id="reviews-swiper">
                        <div class="swiper-wrapper">
                            @foreach($reviewsList as $idx => $review)
                                @php
                                    $reviewerName = is_array($review) ? $review['review_by'] : $review->review_by;
                                    $rating = is_array($review) ? ($review['rating'] ?? 5) : ($review->rating ?? 5);
                                    $message = is_array($review) ? $review['message'] : $review->message;
                                    $createdAt = is_array($review) ? ($review['created_at'] ?? null) : ($review->created_at ?? null);
                                    $avatarBg = $avatarColors[$idx % count($avatarColors)];
                                    
                                    // Extract initials (e.g. "Rashika Sharma" -> "RS")
                                    $cleanName = trim($reviewerName);
                                    $words = preg_split('/\s+/', $cleanName);
                                    $initials = '';
                                    if (count($words) >= 2) {
                                        $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                    } elseif (count($words) == 1 && strlen($words[0]) > 0) {
                                        $initials = strtoupper(substr($words[0], 0, 2));
                                    } else {
                                        $initials = 'PT';
                                    }
                                @endphp
                                <div class="swiper-slide">
                                    <div class="review-slide-card">
                                        <i class="fa-solid fa-quote-right quote-watermark"></i>
                                        <div class="review-card-top">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="review-stars">
                                                    @for($s = 1; $s <= 5; $s++)
                                                        @if($s <= $rating)
                                                            <i class="fa-solid fa-star"></i>
                                                        @else
                                                            <i class="fa-regular fa-star text-muted opacity-50"></i>
                                                        @endif
                                                    @endfor
                                                    <span class="ms-1 fw-bold text-dark" style="font-size: 13px;">{{ number_format($rating, 1) }}</span>
                                                </div>
                                            </div>
                                            <p class="review-comment">
                                                &ldquo;{{ $message }}&rdquo;
                                            </p>
                                        </div>

                                        <div class="review-user-info">
                                            <div class="review-user-avatar" style="background: {{ $avatarBg }};">
                                                {{ $initials }}
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h6 class="review-user-name text-truncate">{{ $reviewerName }}</h6>
                                                <span class="review-badge-verified">
                                                    <i class="fa-solid fa-circle-check"></i> Verified Patient
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </section>

        <!-- NEED HELP CTA BANNER -->
        <div class="cta-banner-section">
            <div class="container">
                <div class="cta-banner">
                    <h2>Need Help Choosing the Right Test?</h2>
                    <p>Our health advisors are available to guide you</p>
                    <div class="cta-actions">
                        @php
                            $setting = \App\Models\Setting::first();
                            $phone = $setting ? $setting->primary_phone : '18001234567';
                        @endphp
                        <a href="tel:{{ $phone }}" class="cta-btn-white">
                            <i class="fa-solid fa-phone"></i> Call:
                            {{ $phone }}
                        </a>
                        <a href="javascript:void(0)" class="cta-btn-dark" data-bs-toggle="modal" data-bs-target="#callbackModal" role="button">
                            <i class="fa-solid fa-headset me-1"></i> Request a Callback
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MAIN SITE FOOTER -->
  @section('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
function initSwiper(selector, options) {
    return new Swiper(selector, Object.assign({
        navigation: {
            nextEl: selector + '-wrapper .swiper-button-next',
            prevEl: selector + '-wrapper .swiper-button-prev',
        },
        spaceBetween: 20,
    }, options));
}

let concernsSwipers = {};

function switchConcernCategory(category, btn) {
    document.querySelectorAll('.concern-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    document.querySelectorAll('.concern-swiper-wrapper-tab').forEach(wrap => wrap.classList.add('d-none'));
    const activeWrapper = document.getElementById('concerns-' + category + '-swiper-wrapper');
    if (activeWrapper) {
        activeWrapper.classList.remove('d-none');

        // Sync concern toggle button state with active tab wrapper
        const btnToggle = document.getElementById('btnToggleConcerns');
        if (btnToggle) {
            const isExp = activeWrapper.classList.contains('is-expanded');
            btnToggle.classList.toggle('is-expanded-btn', isExp);
            btnToggle.innerHTML = isExp 
                ? '<span>View Less Concerns</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-up"></i></span>'
                : '<span>View More Concerns</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>';
        }

        if (concernsSwipers[category]) {
            concernsSwipers[category].update();
        } else {
            concernsSwipers[category] = initSwiper('#concerns-' + category + '-swiper', {
                slidesPerView: 2,
                breakpoints: { 576: { slidesPerView: 3 }, 768: { slidesPerView: 5 }, 1024: { slidesPerView: 6 } }
            });
        }
    }
}

function goToRadiologyConcerns() {
    const radBtn = document.querySelector('.concern-tab-btn[data-category="radiology"]');
    if (radBtn) {
        switchConcernCategory('radiology', radBtn);
    }
    const sec = document.querySelector('.section-concerns');
    if (sec) {
        sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

document.addEventListener("DOMContentLoaded", function() {
    initSwiper('#categories-swiper', {
        slidesPerView: 2,
        breakpoints: { 576: { slidesPerView: 3 }, 768: { slidesPerView: 5 }, 1024: { slidesPerView: 6 } }
    });
    
    // Initialize initial active concern swiper
    concernsSwipers['all'] = initSwiper('#concerns-all-swiper', {
        slidesPerView: 2,
        breakpoints: { 576: { slidesPerView: 3 }, 768: { slidesPerView: 5 }, 1024: { slidesPerView: 6 } }
    });
    concernsSwipers['pathology'] = initSwiper('#concerns-pathology-swiper', {
        slidesPerView: 2,
        breakpoints: { 576: { slidesPerView: 3 }, 768: { slidesPerView: 5 }, 1024: { slidesPerView: 6 } }
    });
    concernsSwipers['radiology'] = initSwiper('#concerns-radiology-swiper', {
        slidesPerView: 2,
        breakpoints: { 576: { slidesPerView: 3 }, 768: { slidesPerView: 5 }, 1024: { slidesPerView: 6 } }
    });

    initSwiper('#tests-swiper', {
        slidesPerView: 2,
        breakpoints: { 768: { slidesPerView: 2.2 }, 1024: { slidesPerView: 3.2 } }
    });
    initSwiper('#packages-swiper', {
        slidesPerView: 2,
        breakpoints: { 768: { slidesPerView: 2.2 }, 1024: { slidesPerView: 3 } }
    });
    initSwiper('#features-swiper', {
        slidesPerView: 2,
        breakpoints: { 576: { slidesPerView: 2.2 }, 992: { slidesPerView: 3 } }
    });
    initSwiper('#blog-swiper', {
        slidesPerView: 2,
        breakpoints: { 768: { slidesPerView: 2.2 }, 1024: { slidesPerView: 3 } }
    });

    initSwiper('#reviews-swiper', {
        slidesPerView: 1.15,
        spaceBetween: 20,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        breakpoints: {
            576: { slidesPerView: 1.6, spaceBetween: 20 },
            768: { slidesPerView: 2.2, spaceBetween: 20 },
            1024: { slidesPerView: 3, spaceBetween: 24 }
        }
    });

    // Real-time search filter for package includes modal tests
    document.querySelectorAll('.package-test-search').forEach(function(input) {
        input.addEventListener('input', function() {
            const targetId = this.dataset.target;
            const term = this.value.toLowerCase().trim();
            const container = document.querySelector(targetId);
            if (!container) return;

            container.querySelectorAll('.package-test-item').forEach(function(item) {
                const text = item.textContent.toLowerCase();
                if (text.includes(term)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});

function toggleHomeFaqs() {
    var hiddenItems = document.querySelectorAll('.faq-hidden-item');
    var btn = document.getElementById('btnToggleFaqs');
    if (!hiddenItems.length) return;

    var isHidden = (hiddenItems[0].style.display === 'none' || hiddenItems[0].classList.contains('d-none'));

    hiddenItems.forEach(function(item) {
        if (isHidden) {
            item.style.display = 'block';
            item.classList.remove('d-none');
        } else {
            item.style.display = 'none';
            item.classList.add('d-none');
        }
    });

    if (btn) {
        btn.classList.toggle('is-expanded-btn', isHidden);
        if (isHidden) {
            btn.innerHTML = '<span>View Less FAQs</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-up"></i></span>';
        } else {
            btn.innerHTML = '<span>View More FAQs</span> <span class="btn-icon-circle"><i class="fa-solid fa-chevron-down"></i></span>';
            var faqSection = document.querySelector('.section-faq');
            if (faqSection) {
                faqSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }
}

function toggleMobileCards(wrapperId, btnElement, sectionLabel) {
    const wrapper = document.getElementById(wrapperId);
    if (!wrapper) return;

    const isExpanded = wrapper.classList.toggle('is-expanded');
    const iconClass = isExpanded ? 'fa-chevron-up' : 'fa-chevron-down';
    const text = isExpanded ? `View Less ${sectionLabel}` : `View More ${sectionLabel}`;
    
    if (btnElement) {
        btnElement.classList.toggle('is-expanded-btn', isExpanded);
        btnElement.innerHTML = `<span>${text}</span> <span class="btn-icon-circle"><i class="fa-solid ${iconClass}"></i></span>`;
    }

    if (!isExpanded) {
        const section = wrapper.closest('section');
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

function toggleMobileConcerns(btnElement) {
    const activeTabWrapper = document.querySelector('.concern-swiper-wrapper-tab:not(.d-none)');
    if (!activeTabWrapper) return;

    const isExpanded = activeTabWrapper.classList.toggle('is-expanded');
    const iconClass = isExpanded ? 'fa-chevron-up' : 'fa-chevron-down';
    const text = isExpanded ? 'View Less Concerns' : 'View More Concerns';

    if (btnElement) {
        btnElement.classList.toggle('is-expanded-btn', isExpanded);
        btnElement.innerHTML = `<span>${text}</span> <span class="btn-icon-circle"><i class="fa-solid ${iconClass}"></i></span>`;
    }

    if (!isExpanded) {
        const section = activeTabWrapper.closest('section');
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

//  let selectedTests = [];

// function renderTags() {
//     const tagContainer = document.getElementById('selectedTags');
//     tagContainer.innerHTML = "";

//     selectedTests.forEach(test => {
//         const tag = document.createElement("span");
//         tag.className = "badge bg-primary me-1 p-2";
//         tag.innerHTML = test +
//             ' <span class="ms-1" style="cursor:pointer" onclick="removeTag(\'' + test + '\')">×</span>';
//         tagContainer.appendChild(tag);
//     });
   
//     document.getElementById("searchInput").value = selectedTests.join(", ");
// }

// function removeTag(test) {
//     selectedTests = selectedTests.filter(t => t !== test);
//     renderTags();
// }

// document.addEventListener("DOMContentLoaded", function() {
//     const searchInput = document.getElementById("searchInput");

//     // When clicking Book button
//     document.querySelectorAll(".add-test-btn").forEach(btn => {
//         btn.addEventListener("click", function() {

//             const testName = this.dataset.test;
//             if (!selectedTests.includes(testName)) {
//                 selectedTests.push(testName);
//             }

//             renderTags();

//             // Scroll to search bar
//             searchInput.scrollIntoView({
//                 behavior: "smooth",
//                 block: "center"
//             });

//             setTimeout(() => {
//                 searchInput.focus();
//             }, 300);
//         });
//     });

//     // Manual search button
//     document.getElementById("searchBtn").addEventListener("click", function() {
//         runSearch(); // 👍 now search happens ONLY here
//     });
// });


// function runSearch() {
//     const query = document.getElementById("searchInput").value.trim();

//     if (query === "") return;

//     // Convert comma separated tests to array
//     const tests = query.split(',').map(t => t.trim()).filter(Boolean);

//     if (tests.length === 0) return;

//     // Redirect to Test Results page
//     const url = "{{ route('home.search') }}" + "?items=" + encodeURIComponent(tests.join(','));
//     window.location.href = url;
// }

let selectedTests = [];

// Helper to get currently visible and active search input element
function getActiveSearchInput() {
    const active = document.querySelector('.search-input-field:focus');
    if (active && active.offsetParent !== null) return active;

    const isMobile = window.innerWidth < 768;
    if (isMobile) {
        const mInput = document.getElementById('searchInputMobile');
        if (mInput && mInput.offsetParent !== null) return mInput;
    }
    const dInput = document.getElementById('searchInputDesktop');
    if (dInput && dInput.offsetParent !== null) return dInput;

    return document.getElementById('searchInputMobile') || 
           document.getElementById('searchInputDesktop') || 
           document.getElementById('searchInput');
}

// Renders tags across active search inputs
function renderTags() {
    const containers = [
        document.getElementById('selectedTagsDesktop'),
        document.getElementById('selectedTagsMobile'),
        document.getElementById('selectedTags')
    ].filter(Boolean);

    containers.forEach(container => {
        container.innerHTML = "";
        selectedTests.forEach(test => {
            const tag = document.createElement("span");
            tag.className = "badge bg-primary me-1 p-2";
            tag.innerHTML = test + ' <span class="ms-1" style="cursor:pointer" onclick="removeTag(\'' + test.replace(/'/g, "\\'") + '\')">&times;</span>';
            container.appendChild(tag);
        });
        container.style.display = selectedTests.length > 0 ? "flex" : "none";
    });

    const inputs = [
        document.getElementById('searchInputDesktop'),
        document.getElementById('searchInputMobile'),
        document.getElementById('searchInput')
    ].filter(Boolean);

    inputs.forEach(input => {
        input.value = selectedTests.join(", ");
    });
}

// Removes individual badges from the multi-test queue
function removeTag(test) {
    selectedTests = selectedTests.filter(t => t !== test);
    renderTags();
}

// Handles clicking on Popular Search pills / tags -> redirects single test/package to Your Selected Tests & Packages page
window.goToPopularSearch = function(name, type, id) {
    const city = localStorage.getItem("selectedCity") || "";
    let url;
    if (type === 'package' && id) {
        url = "{{ route('home.search') }}?packages=" + encodeURIComponent(id) + "&items=" + encodeURIComponent(name);
    } else {
        url = "{{ route('home.search') }}?items=" + encodeURIComponent(name);
    }
    if (city) {
        url += "&city=" + encodeURIComponent(city);
    }
    window.location.href = url;
};

// Handles clicking on Popular Search pills / tags for backward compatibility
window.selectPopularSearch = function(testName) {
    window.goToPopularSearch(testName, 'test');
};

// Primary search execution redirector
function runSearch(inputEl) {
    const input = inputEl || getActiveSearchInput();
    let query = "";
    if (input && input.value) {
        query = input.value.trim();
    } else if (selectedTests.length > 0) {
        query = selectedTests.join(', ');
    }

    if (query === "") {
        if (input) input.focus();
        return;
    }

    // Split items by commas if users multi-select items
    const tests = query.split(',').map(t => t.trim()).filter(Boolean);
    if (tests.length === 0) return;

    const city = localStorage.getItem("selectedCity") || "";
    // Redirect to the backend Laravel search route handler
    const url = "{{ route('home.search') }}" + "?items=" + encodeURIComponent(tests.join(',')) + (city ? "&city=" + encodeURIComponent(city) : "");
    window.location.href = url;
}

document.addEventListener("DOMContentLoaded", function() {
    // Sync city names across all location display elements
    const savedCity = localStorage.getItem("selectedCity") || "Delhi";
    document.querySelectorAll('.heroCityName, #heroCityName, .headerCityName, #headerCityName').forEach(el => {
        el.textContent = savedCity;
    });

    // HTML escaping helper
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Helper syntax highlighter engine targeting strings in the view list
    function highlight(text, keyword) {
        if (!text) return '';
        const safeText = escapeHtml(text);
        if (!keyword) return safeText;
        const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const regex = new RegExp(`(${escaped})`, 'ig');
        return safeText.replace(regex, '<mark class="search-highlight">$1</mark>');
    }

    // Configure search input pairs (Desktop and Mobile)
    const searchPairs = [
        { 
            input: document.getElementById('searchInputDesktop'), 
            dropdown: document.getElementById('searchDropdownDesktop'), 
            btn: document.getElementById('searchBtnDesktop') 
        },
        { 
            input: document.getElementById('searchInputMobile'), 
            dropdown: document.getElementById('searchDropdownMobile'), 
            btn: document.getElementById('searchBtnMobile') 
        },
        { 
            input: document.getElementById('searchInput'), 
            dropdown: document.getElementById('searchDropdown'), 
            btn: document.getElementById('searchBtn') 
        }
    ];

    searchPairs.forEach(pair => {
        if (!pair.input) return;

        let debounce;

        // Button search trigger
        if (pair.btn) {
            pair.btn.addEventListener('click', function(e) {
                e.preventDefault();
                runSearch(pair.input);
            });
        }

        // Enter key search trigger
        pair.input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                runSearch(pair.input);
            }
        });

        // Autocomplete suggestions
        if (pair.dropdown) {
            pair.input.addEventListener('input', function() {
                clearTimeout(debounce);
                const keyword = this.value.trim();

                if (keyword.length < 1 || this.value.includes(',')) {
                    pair.dropdown.classList.add('d-none');
                    pair.dropdown.innerHTML = '';
                    return;
                }

                // Show instant loading state so dropdown displays immediately
                pair.dropdown.innerHTML = `
                    <div class="search-loading-state">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                        <span>Searching for "<strong>${escapeHtml(keyword)}</strong>"...</span>
                    </div>
                `;
                pair.dropdown.classList.remove('d-none');

                debounce = setTimeout(() => {
                    const city = localStorage.getItem("selectedCity") || '';
                    const searchUrl = "{{ route('search.suggestions', [], false) }}";
                    fetch(`${searchUrl}?keyword=${encodeURIComponent(keyword)}&city=${encodeURIComponent(city)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => {
                            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                            return res.json();
                        })
                        .then(data => renderSuggestions(data, pair.input, pair.dropdown))
                        .catch(err => {
                            console.error("Search suggestions fetch error:", err);
                        });
                }, 200);
            });

            pair.input.addEventListener('focus', function() {
                if (this.value.trim().length >= 1 && !this.value.includes(',')) {
                    if (pair.dropdown.children.length > 0) {
                        pair.dropdown.classList.remove('d-none');
                    } else {
                        this.dispatchEvent(new Event('input'));
                    }
                }
            });
        }
    });

    // Voice Search for mobile microphone icon
    const voiceBtn = document.getElementById('voiceSearchBtnMobile');
    if (voiceBtn) {
        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (SpeechRec) {
            const recognition = new SpeechRec();
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'en-IN';

            let isListening = false;

            voiceBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (isListening) {
                    recognition.stop();
                    return;
                }
                try {
                    recognition.start();
                    isListening = true;
                    voiceBtn.classList.add('listening');
                } catch (err) {
                    console.error('Speech recognition error:', err);
                }
            });

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                const mInput = document.getElementById('searchInputMobile');
                if (mInput) {
                    mInput.value = transcript;
                    mInput.dispatchEvent(new Event('input', { bubbles: true }));
                    mInput.focus();
                }
            };

            recognition.onend = function() {
                isListening = false;
                voiceBtn.classList.remove('listening');
            };

            recognition.onerror = function() {
                isListening = false;
                voiceBtn.classList.remove('listening');
            };
        } else {
            voiceBtn.addEventListener('click', function() {
                const mInput = document.getElementById('searchInputMobile');
                if (mInput) mInput.focus();
            });
        }
    }

    // Select a single item from search dropdown preview and proceed
    window.selectSearchPreview = function(name, url) {
        document.querySelectorAll('.search-dropdown').forEach(d => d.classList.add('d-none'));
        const city = localStorage.getItem("selectedCity") || "";
        if (url) {
            const separator = url.includes('?') ? '&' : '?';
            if (city && !url.includes('city=')) {
                url += separator + 'city=' + encodeURIComponent(city);
            }
            window.location.href = url;
        } else {
            const visibleInput = getActiveSearchInput();
            if (visibleInput) {
                visibleInput.value = name;
                runSearch(visibleInput);
            }
        }
    };

    // Build enhanced search dropdown preview menu
    function renderSuggestions(data, inputEl, dropdownEl) {
        dropdownEl.innerHTML = '';
        let hasResults = false;
        const keyword = inputEl.value.trim();

        // 1. TESTS
        if (data.tests && data.tests.length) {
            hasResults = true;
            dropdownEl.innerHTML += `
                <div class="search-category-header">
                    <div class="cat-title"><i class="fa-solid fa-vial text-primary"></i> <span>TESTS</span></div>
                    <span class="search-cat-count">${data.tests.length} ${data.tests.length === 1 ? 'test' : 'tests'}</span>
                </div>
            `;
            data.tests.forEach(item => {
                const escapedName = item.label.replace(/'/g, "\\'");
                let metaHtml = '';
                if (item.parameters && Number(item.parameters) > 0) {
                    metaHtml += `<span class="search-pill-meta"><i class="fa-solid fa-list-check"></i> ${item.parameters} ${Number(item.parameters) === 1 ? 'Parameter' : 'Parameters'}</span>`;
                }
                if (item.code) {
                    metaHtml += `<span class="search-pill-code">${escapeHtml(item.code)}</span>`;
                }

                dropdownEl.innerHTML += `
                    <div class="search-item" onclick="selectSearchPreview('${escapedName}', '${item.url}')">
                        <div class="search-item-avatar avatar-test">
                            <i class="fa-solid fa-vial"></i>
                        </div>
                        <div class="search-item-info">
                            <span class="search-item-label">${highlight(item.label, keyword)}</span>
                            ${metaHtml ? `<div class="search-meta-row">${metaHtml}</div>` : ''}
                            ${item.hint ? `<span class="search-item-hint">${highlight(item.hint, keyword)}</span>` : ''}
                        </div>
                        <div class="search-item-right">
                            <span class="search-badge badge-test">Test</span>
                            <i class="fa-solid fa-chevron-right search-row-arrow"></i>
                        </div>
                    </div>
                `;
            });
        }

        // 2. PACKAGES
        if (data.packages && data.packages.length) {
            hasResults = true;
            dropdownEl.innerHTML += `
                <div class="search-category-header">
                    <div class="cat-title"><i class="fa-solid fa-boxes-stacked text-success"></i> <span>HEALTH PACKAGES</span></div>
                    <span class="search-cat-count">${data.packages.length} ${data.packages.length === 1 ? 'package' : 'packages'}</span>
                </div>
            `;
            data.packages.forEach(item => {
                const escapedName = item.label.replace(/'/g, "\\'");
                let metaHtml = '';
                if (item.parameters && Number(item.parameters) > 0) {
                    metaHtml += `<span class="search-pill-meta meta-green"><i class="fa-solid fa-circle-check"></i> ${item.parameters} Tests Included</span>`;
                }
                if (item.offer_price) {
                    metaHtml += `
                        <div class="search-price-wrap">
                            <span class="search-offer-price">₹${Number(item.offer_price).toLocaleString('en-IN')}</span>
                            ${item.mrp_price && Number(item.mrp_price) > Number(item.offer_price) ? `<span class="search-mrp-price">₹${Number(item.mrp_price).toLocaleString('en-IN')}</span>` : ''}
                        </div>
                    `;
                }

                dropdownEl.innerHTML += `
                    <div class="search-item" onclick="selectSearchPreview('${escapedName}', '${item.url}')">
                        <div class="search-item-avatar avatar-package">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div class="search-item-info">
                            <span class="search-item-label">${highlight(item.label, keyword)}</span>
                            ${metaHtml ? `<div class="search-meta-row">${metaHtml}</div>` : ''}
                            ${item.hint ? `<span class="search-item-hint">${highlight(item.hint, keyword)}</span>` : ''}
                        </div>
                        <div class="search-item-right">
                            <span class="search-badge badge-package">Package</span>
                            <i class="fa-solid fa-chevron-right search-row-arrow"></i>
                        </div>
                    </div>
                `;
            });
        }

        // 3. LABS
        if (data.labs && data.labs.length) {
            hasResults = true;
            dropdownEl.innerHTML += `
                <div class="search-category-header">
                    <div class="cat-title"><i class="fa-solid fa-hospital text-info"></i> <span>DIAGNOSTIC LABS</span></div>
                    <span class="search-cat-count">${data.labs.length} ${data.labs.length === 1 ? 'lab' : 'labs'}</span>
                </div>
            `;
            data.labs.forEach(item => {
                const escapedName = item.label.replace(/'/g, "\\'");
                dropdownEl.innerHTML += `
                    <div class="search-item" onclick="selectSearchPreview('${escapedName}', '${item.url}')">
                        <div class="search-item-avatar avatar-lab">
                            <i class="fa-solid fa-building-circle-check"></i>
                        </div>
                        <div class="search-item-info">
                            <span class="search-item-label">${highlight(item.label, keyword)}</span>
                            <span class="search-item-hint"><i class="fa-solid fa-location-dot me-1 text-primary"></i>Accredited Lab Partner</span>
                        </div>
                        <div class="search-item-right">
                            <span class="search-badge badge-lab">Lab</span>
                            <i class="fa-solid fa-chevron-right search-row-arrow"></i>
                        </div>
                    </div>
                `;
            });
        }

        // 4. CATEGORIES
        if (data.categories && data.categories.length) {
            hasResults = true;
            dropdownEl.innerHTML += `
                <div class="search-category-header">
                    <div class="cat-title"><i class="fa-solid fa-shapes text-purple"></i> <span>HEALTH CONCERNS &amp; CATEGORIES</span></div>
                    <span class="search-cat-count">${data.categories.length} found</span>
                </div>
            `;
            data.categories.forEach(item => {
                const escapedName = item.label.replace(/'/g, "\\'");
                dropdownEl.innerHTML += `
                    <div class="search-item" onclick="selectSearchPreview('${escapedName}', '${item.url}')">
                        <div class="search-item-avatar avatar-category">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <div class="search-item-info">
                            <span class="search-item-label">${highlight(item.label, keyword)}</span>
                            <span class="search-item-hint"><i class="fa-solid fa-tag me-1 text-purple"></i>View curated tests &amp; packages</span>
                        </div>
                        <div class="search-item-right">
                            <span class="search-badge badge-category">Category</span>
                            <i class="fa-solid fa-chevron-right search-row-arrow"></i>
                        </div>
                    </div>
                `;
            });
        }

        if (hasResults) {
            // Footer: View all results
            dropdownEl.innerHTML += `
                <div class="search-dropdown-footer" onclick="runSearch(getActiveSearchInput())">
                    <span>View all results for "<strong>${escapeHtml(keyword)}</strong>"</span>
                    <i class="fa-solid fa-arrow-right-long ms-2"></i>
                </div>
            `;
        } else if (keyword.length >= 1) {
            dropdownEl.innerHTML = `
                <div class="search-empty-state">
                    <div class="search-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <div class="search-empty-title">No tests or packages found matching "<strong>${escapeHtml(keyword)}</strong>"</div>
                    <div class="search-empty-desc">Try popular searches like <strong>CBC</strong>, <strong>Lipid Profile</strong>, <strong>Thyroid</strong>, or <strong>Diabetes</strong>, or press Enter to search full catalog.</div>
                </div>
            `;
            hasResults = true;
        }

        dropdownEl.classList.toggle('d-none', !hasResults);
    }

    // Hide suggestions menu if user clicks outside search containers
    document.addEventListener('click', e => {
        if (!e.target.closest('.search-box') && 
            !e.target.closest('.hero-v2-search-card') && 
            !e.target.closest('.search-banner') &&
            !e.target.closest('.search-dropdown') &&
            !e.target.closest('.hero-v2-search-input-wrapper')) {
            document.querySelectorAll('.search-dropdown').forEach(d => d.classList.add('d-none'));
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.search-dropdown').forEach(d => d.classList.add('d-none'));
        }
    });

    // Capture selections made from individual "Book" card layouts elsewhere on the page
    document.querySelectorAll(".add-test-btn").forEach(btn => {
        btn.addEventListener("click", function() {
            const testName = this.dataset.test;
            if (!selectedTests.includes(testName)) {
                selectedTests.push(testName);
            }

            renderTags();

            const visibleInput = getActiveSearchInput();
            if (visibleInput) {
                visibleInput.scrollIntoView({
                    behavior: "smooth",
                    block: "center"
                });
                setTimeout(() => {
                    visibleInput.focus();
                }, 300);
            }
        });
    });

    // Handle Tab switching for Search by Health Concerns
    const filterTabs = document.querySelectorAll('.filter-tabs .tab-btn');
    const concernsGrid = document.getElementById('concernsGrid');
    const alphabetGrid = document.getElementById('alphabetGrid');
    const alphabetGridWrapper = document.getElementById('alphabetGridWrapper');

    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs
            filterTabs.forEach(t => {
                t.classList.remove('active', 'btn-dark');
                t.classList.add('btn-outline-secondary');
            });
            // Add active class to clicked tab
            this.classList.add('active', 'btn-dark');
            this.classList.remove('btn-outline-secondary');

            const target = this.getAttribute('data-target');

            if (target === 'alphabetGrid') {
                concernsGrid.classList.add('d-none');
                alphabetGridWrapper.classList.remove('d-none');
                alphabetGrid.style.display = 'grid';

                // Generate A-Z if not yet generated
                if (alphabetGrid.children.length === 0) {
                    let lettersHTML = '';
                    for (let i = 65; i <= 90; i++) {
                        let letter = String.fromCharCode(i);
                        lettersHTML += `
                            <div class="alphabet-item text-center" onclick="window.location.href='{{ route('tests.index') }}?letter=${letter}'" style="cursor: pointer; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px 0; transition: all 0.3s;">
                                <span class="fw-bold" style="font-size: 1.2rem; color: #0b5c56;">${letter}</span>
                            </div>
                        `;
                    }
                    alphabetGrid.innerHTML = lettersHTML;

                    // Add hover effects dynamically
                    document.querySelectorAll('.alphabet-item').forEach(item => {
                        item.addEventListener('mouseenter', function() {
                            this.style.background = 'var(--bs-primary-bg-subtle)';
                            this.style.borderColor = 'var(--bs-primary-bg-subtle)';
                        });
                        item.addEventListener('mouseleave', function() {
                            this.style.background = '#f8f9fa';
                            this.style.borderColor = '#dee2e6';
                            this.querySelector('span').style.color = '#0b5c56';
                        });
                    });
                }
            } else {
                alphabetGridWrapper.classList.add('d-none');
                concernsGrid.classList.remove('d-none');
            }
        });
    });

    // Initialize first tab as active color
    const activeTab = document.querySelector('.filter-tabs .tab-btn.active');
    if (activeTab) {
        activeTab.classList.remove('btn-outline-secondary');
        activeTab.classList.add('btn-dark');
    }
});
</script>

  @endsection     
@endsection
