@extends('patient.layouts.app')

@section('title', 'My Cart')

@section('content')
<style>
.cart-wrapper {
    background: #f5f6f7;
    padding: 30px 0;
}

.cart-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 16px rgba(0,0,0,.04);
}

.lab-header {
    background: #e9faf6;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lab-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.lab-logo {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #00bfa6;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.test-row {
    display: flex;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #eee;
    flex-wrap: wrap;
}

.test-img {
    width: 56px;
    height: 56px;
    background: #eef5ff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.price-old {
    text-decoration: line-through;
    color: #999;
    font-size: 13px;
}

.price-new {
    font-size: 18px;
    font-weight: 700;
}

.discount {
    color: #e40046;
    font-size: 13px;
    font-weight: 600;
}

.test-meta {
    font-size: 13px;
    color: #666;
}

.link-btn {
    color: #00a98f;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.add-more {
    text-align: center;
    padding-top: 15px;
    font-weight: 600;
    color: #00a98f;
    text-decoration:none;
}

/* RIGHT SUMMARY */
.summary-card {
    background: #fff;
    border-radius: 18px;
    padding: 22px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 14px;
}

.summary-row.discount {
    color: #0d6efd;
    font-weight: 600;
}

.total-row {
    border-top: 1px solid #eee;
    padding-top: 15px;
    font-size: 18px;
    font-weight: 700;
}

.saving-box {
    background: #eaf9ef;
    color: #0d6efd;
    border-radius: 12px;
    padding: 14px;
    margin-top: 18px;
    font-weight: 600;
    text-align: center;
}

.proceed-btn {
    background: #e02b20;
    color: #fff;
    border-radius: 30px;
    padding: 16px;
    font-size: 18px;
    font-weight: 600;
    width: 100%;
    border: none;
    margin-top: 20px;
}

/***popup style***/
.patient-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.4);
    display: none;
    justify-content: flex-end;
    z-index: 9999;
}

.patient-panel {
    background: #fff;
    width: 420px;
    height: 100%;
    padding: 20px;
    animation: slideIn .3s ease;
}

@keyframes slideIn {
    from { transform: translateX(100%); }
    to { transform: translateX(0); }
}

.patient-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.close-btn {
    cursor: pointer;
    font-size: 20px;
}

.note {
    font-size: 13px;
    color: #666;
    margin: 10px 0;
}

.patient-card {
    display: flex;
    gap: 12px;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 6px;
    margin-bottom: 6px;
    cursor: pointer;
}

.patient-card input {
    accent-color: #20c997;
}

.patient-card:has(input:checked) {
    background: #eafaf5;
    border-color: #20c997;
}

.badge {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 6px;
}

.add-patient {
    display: block;
    margin: 15px 0;
    color: #0d6efd;
    font-weight: 600;
    text-decoration: none;
}

.select-slot-btn {
    background: #e02b20;
    color: #fff;
    width: 100%;
    border-radius: 30px;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    border: none;
}



.service-toggle {
    display: inline-flex;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    background: #f9fafb;
}

.service-toggle label {
    padding: 8px 2px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    color: #374151;
    border-right: 1px solid #e5e7eb;
    transition: .2s;
    display: flex;
    align-items: center;
    gap: 6px;
}

.service-toggle label:last-child {
    border-right: none;
}

.service-toggle input {
    display: none;
}

.service-toggle input:checked + span {
    background: #0d6efd;
    color: #fff;
}

.service-toggle span {
    padding: 6px 14px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* --- CART SERVICE TYPE FILTER TABS --- */
.cart-service-filter-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 10px 14px;
}

.filter-pills-group {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.cart-filter-btn {
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    outline: none;
}

.cart-filter-btn:hover {
    border-color: #0076ce;
    color: #0076ce;
    background: #f0f7ff;
    transform: translateY(-1px);
}

.cart-filter-btn.active {
    background: #0076ce;
    color: #ffffff;
    border-color: #0076ce;
    box-shadow: 0 2px 8px rgba(0, 118, 206, 0.25);
}

.filter-pill-badge {
    background: #e2e8f0;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 20px;
    transition: all 0.2s ease;
}

.cart-filter-btn.active .filter-pill-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

.cart-filter-btn:hover:not(.active) .filter-pill-badge {
    background: #dbeafe;
    color: #0076ce;
}

.schedule-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
}

.schedule-header {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    margin-bottom: 12px;
}

.schedule-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #eef2ff;
    color: #0d6efd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.schedule-input {
    background: #f9fafb;
    border-radius: 10px;
    padding: 10px 12px;
    border: 1px solid #e5e7eb;
}

.schedule-input input {
    border: none;
    background: transparent;
    padding: 0;
    font-size: 14px;
}

.schedule-input input:focus {
    box-shadow: none;
}
.field-error {
    border-color: #dc3545 !important;
    background: #fff5f5;
}

.error-text {
    color: #dc3545;
    font-size: 13px;
    margin-top: 6px;
}
.test-meta {
    font-size: 13px;
    color: #4b5563;
    display: flex;
    align-items: center;
    gap: 6px;
}
.lab-info .text-muted {
    max-width: 320px;
    line-height: 1.4;
}

/* Choose Lab Modal Modern Styling */
.choose-lab-modal-dialog {
    max-width: 540px;
}
.choose-lab-modal-dialog .modal-content {
    border-radius: 20px;
    border: none;
    box-shadow: 0 20px 45px rgba(0,0,0,0.15);
    overflow: hidden;
}
.choose-lab-modal-dialog .modal-header {
    background: linear-gradient(135deg, #0076ce 0%, #005a9e 100%);
    color: #ffffff;
    padding: 18px 24px;
    border-bottom: none;
}
.choose-lab-modal-dialog .modal-title {
    font-weight: 700;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.choose-lab-card {
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #ffffff;
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
}
.choose-lab-card:hover {
    border-color: #0284c7;
    background: #f8fafc;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 118, 206, 0.08);
}
.choose-lab-card:has(input:checked) {
    border-color: #0284c7;
    background: #f0f9ff;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
}
.choose-lab-card .lab-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #e0f2fe;
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.choose-lab-card:has(input:checked) .lab-icon-box {
    background: #0284c7;
    color: #ffffff;
}

/* --- BULK SCHEDULE COLLECTION CARD --- */
.bulk-schedule-card {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border: 1.5px solid #bae6fd;
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 18px;
    box-shadow: 0 2px 10px rgba(2, 132, 199, 0.06);
    transition: all 0.3s ease;
}

.bulk-schedule-title {
    font-weight: 700;
    font-size: 14px;
    color: #0369a1;
    display: flex;
    align-items: center;
    gap: 8px;
}

.bulk-schedule-badge {
    background: #0284c7;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
}

.bulk-schedule-card .schedule-input {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    padding: 8px 12px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.bulk-schedule-card .schedule-input:focus-within {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
}

.bulk-apply-btn {
    background: #0284c7;
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 8.5px 16px;
    font-weight: 600;
    font-size: 13.5px;
    width: 100%;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.bulk-apply-btn:hover {
    background: #0369a1;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
}

.bulk-apply-btn:active {
    transform: translateY(0);
}

.copy-schedule-link {
    font-size: 11.5px;
    font-weight: 600;
    color: #0284c7;
    text-decoration: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: color 0.15s ease;
}
.copy-schedule-link:hover {
    color: #0369a1;
    text-decoration: underline;
}

</style>

<div class="cart-wrapper">
    <div class="container">
    <h2 class="fw-bold mb-4">My Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

 <div class="row g-4">
        @if(count($cart) > 0)
        @php
            $firstItem = reset($cart);
            $hasItemWithoutLab = false;
            foreach($cart as $item) {
                if (empty($item['lab_id'])) {
                    $hasItemWithoutLab = true;
                    break;
                }
            }
        @endphp
            <!-- LEFT : CART ITEMS -->
            <div class="col-lg-8">
                <div class="cart-card">

                   <!--  <h5 class="fw-bold mb-3">Lab Tests (1)</h5> -->

                    <!-- LAB HEADER -->
                    <div class="lab-header mb-3 text-center">
                        <div class="lab-info d-inline-flex align-items-center gap-2">
                            <div>
                                @if(!$hasItemWithoutLab)
                                    <div class="d-flex align-items-center justify-content-center gap-3">
                                        <div>
                                            <div class="fw-bold">
                                                {{ $firstItem['lab_name'] }}
                                            </div>
                                            @if(!empty($firstItem['lab_address']))
                                                <div class="text-muted small">
                                                    <i class="bi bi-geo-alt-fill me-1"></i>
                                                    {{ $firstItem['lab_address'] }}
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#chooseLabModal">
                                            Change Lab
                                        </button>
                                    </div>
                                @else
                                    <div class="fw-bold text-danger mb-2">
                                        No Lab Selected
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#chooseLabModal">
                                        Choose Lab
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- VISIT TYPE FILTER TABS -->
                    <div class="cart-service-filter-card mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="filter-pills-group d-flex align-items-center gap-2">
                                <button type="button" class="cart-filter-btn active" data-filter="all" onclick="filterCartByService('all', this)">
                                    <i class="fa-solid fa-layer-group"></i> All Items 
                                    <span class="filter-pill-badge" id="filterCountAll">{{ count($cart) }}</span>
                                </button>
                                <button type="button" class="cart-filter-btn" data-filter="Home Visit" onclick="filterCartByService('Home Visit', this)">
                                    <span>🏠 Home Visit</span> 
                                    <span class="filter-pill-badge" id="filterCountHome">0</span>
                                </button>
                                <button type="button" class="cart-filter-btn" data-filter="Lab Visit" onclick="filterCartByService('Lab Visit', this)">
                                    <span>🏥 Lab Visit</span> 
                                    <span class="filter-pill-badge" id="filterCountLab">0</span>
                                </button>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill px-3 py-1.5 fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 12.5px; border-color: #cbd5e1;">
                                    <i class="fa-solid fa-sliders me-1 text-primary"></i> Set All
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-2" style="border-radius: 12px; font-size: 13px;">
                                    <li>
                                        <a class="dropdown-item rounded py-1.5 fw-semibold" href="javascript:void(0)" onclick="setAllCartService('Home Visit')">
                                            🏠 Set All to Home Visit
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded py-1.5 fw-semibold" href="javascript:void(0)" onclick="setAllCartService('Lab Visit')">
                                            🏥 Set All to Lab Visit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item rounded py-1.5 fw-semibold text-primary" href="javascript:void(0)" onclick="focusBulkSchedule()">
                                            📅 Set Schedule for All
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- BULK SCHEDULE COLLECTION CARD -->
                    <div class="bulk-schedule-card" id="bulkScheduleCard">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <div class="bulk-schedule-title">
                                <span>📅</span>
                                <span id="bulkScheduleHeading">Schedule Collection for All Items</span>
                                <span class="bulk-schedule-badge" id="bulkTargetBadge">{{ count($cart) }} Items</span>
                            </div>
                            <small class="text-muted" id="bulkScheduleSubtitle">
                                Set date & time once for all filtered items
                            </small>
                        </div>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-5 col-6">
                                <label class="small text-secondary mb-1 fw-bold" style="font-size: 12px;">Collection Date</label>
                                <div class="schedule-input" id="bulkDateWrapper">
                                    <input type="date" id="bulkCollectionDate" class="form-control form-control-sm" min="{{ now()->toDateString() }}">
                                </div>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="small text-secondary mb-1 fw-bold" style="font-size: 12px;">Time Slot</label>
                                <div class="schedule-input" id="bulkTimeWrapper">
                                    <input type="time" id="bulkCollectionTime" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-md-3 col-12">
                                <button type="button" class="bulk-apply-btn" id="bulkApplyBtn" onclick="applyBulkSchedule()">
                                    <i class="fa-solid fa-calendar-check"></i> <span id="bulkApplyBtnText">Apply to All ({{ count($cart) }})</span>
                                </button>
                            </div>
                        </div>
                        <div id="bulkScheduleSuccessMsg" class="small text-success fw-bold mt-2" style="display: none;">
                            <i class="fa-solid fa-circle-check me-1"></i> <span id="bulkSuccessText">Schedule applied successfully!</span>
                        </div>
                    </div>

                    <!-- Filter Empty State Message -->
                    <div id="filterEmptyMessage" class="text-center py-4 text-muted border rounded-3 my-3 bg-light" style="display: none;">
                        <i class="fa-solid fa-filter-circle-xmark fa-2x mb-2 text-secondary"></i>
                        <p class="mb-2 fw-semibold">No items match the selected visit filter.</p>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="filterCartByService('all', document.querySelector('.cart-filter-btn[data-filter=\'all\']'))">
                            Show All Items
                        </button>
                    </div>

                @foreach($cart as $id => $item)
                    @php
                        $serviceType = trim($item['lab_service_type'] ?? 'Both');

                        $allowHome = in_array($serviceType, ['Home Visit', 'Both']);
                        $allowLab  = in_array($serviceType, ['Lab Visit', 'Both']);
                        $currentSelectedService = $item['service_type'] ?? ($allowHome ? 'Home Visit' : ($allowLab ? 'Lab Visit' : 'Home Visit'));
                    @endphp
                    <!-- TEST ITEM -->
                    <div class="test-row cart-test" data-test-id="{{ $id }}" data-service-type="{{ $currentSelectedService }}" data-allow-home="{{ $allowHome ? '1' : '0' }}" data-allow-lab="{{ $allowLab ? '1' : '0' }}">

                        <div class="test-img">
                            🧪
                        </div>

                        <div class="flex-grow-1">
                            <!-- <div class="fw-bold">{{ $item['name'] }}</div> -->
                            <div class="fw-bold">
                                {{ $item['name'] }}

                                @if($item['type'] === 'package')
                                    <span class="badge bg-warning text-dark ms-2">Package</span>
                                @endif
                            </div>


                            <div class="d-flex align-items-center gap-2 my-1">
                                @if(!empty($item['lab_id']))
                                    <span class="price-new">₹{{ $item['price'] }}</span>
                                     @if(!empty($item['mrp']) && $item['mrp'] > $item['price'])
                                        <span class="price-old">₹{{ $item['mrp'] }}</span>
                                    @endif
                                @else
                                    <span class="text-muted small fw-bold"><i class="fa fa-info-circle"></i> Price varies by lab</span>
                                @endif
                            </div>
                            
                                @if(!empty($item['reporting_time']))
                                    <div class="test-meta">
                                        🕒 Reporting Time 
                                        <b>{{ format_reporting_time($item['reporting_time']) }}</b>
                                    </div>
                                @endif

                                @if(!empty($item['test_preparation']))
                                    <div class="test-meta">
                                        🍽️ {{ $item['test_preparation'] }}
                                    </div>
                                @else
                                    <div class="test-meta">
                                        🍽️ No special preparation required
                                    </div>
                                @endif
                            <div class="d-flex gap-3 mt-2">
                                <a href="{{ route('cart.remove', $id) }}" class="link-btn text-danger">Delete</a>
                            </div>

                        </div>

                        <input type="hidden" name="service_type_{{ $id }}" value="{{ $currentSelectedService }}">

                       <div class="schedule-card mt-3 p-2">
                            <div class="schedule-header d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="schedule-icon">📅</div>
                                    <div>Schedule Collection</div>
                                </div>
                                <a href="javascript:void(0)" class="copy-schedule-link" onclick="copyScheduleToAll('{{ $id }}')" title="Apply this date & time to all items">
                                    <i class="fa-regular fa-copy"></i> Apply to all
                                </a>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="small text-muted mb-1 d-block">Date</label>
                                    <div class="schedule-input">
                                        <input type="date"
                                               class="form-control form-control-sm collection-date"
                                               value="{{ $item['collection_date'] ?? '' }}"
                                               min="{{ now()->toDateString() }}"
                                               onchange="updateTestSlot('{{ $id }}')">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="small text-muted mb-1 d-block">Time</label>
                                    <div class="schedule-input">
                                        <input type="time"
                                               class="form-control form-control-sm collection-time"
                                               value="{{ $item['collection_time'] ?? '' }}"
                                               onchange="updateTestSlot('{{ $id }}')">
                                    </div>
                                </div>
                            </div>
                        </div>



                </div>
                @endforeach
                    <div class="text-center pt-3 mt-2 border-top">
                        <a href="{{ route('tests.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold small">
                            <i class="fa fa-plus me-1"></i> Add More Tests &amp; Packages
                        </a>
                    </div>
                </div>
            </div>

            <!-- RIGHT : SUMMARY -->
            <div class="col-lg-4">
                <div class="summary-card">
                    <h5 class="fw-bold mb-3">Payment details</h5>

                    @if(!$hasItemWithoutLab)
                        <div class="summary-row">
                            <span>MRP Total</span>
                            <span>₹{{ number_format($mrpTotal, 2) }}</span>
                        </div>

                        <div class="summary-row">
                            <span>Product Discount</span>
                            <span class="summary-row discount">-₹{{ number_format($discount, 2) }}</span>
                        </div>

                        <div class="summary-row total-row">
                            <span>Total Payable</span>
                            <span>₹{{ number_format($payableTotal, 2) }}</span>
                        </div>

                        <div class="saving-box">
                            You saved a total of ₹{{ number_format($discount, 2) }}
                        </div>
                    @else
                        <div class="alert alert-warning small text-center mb-0">
                            Please choose a lab to see pricing details.
                        </div>
                    @endif
                </div>

                @if(!$hasItemWithoutLab)
                    <button class="proceed-btn" onclick="validateCartAndProceed()">Proceed</button>
                @else
                    <button class="proceed-btn" style="background:#ccc; cursor:not-allowed;" disabled>Proceed</button>
                @endif
            </div>

             @else
            <p class="text-center text-muted">Your cart is empty.</p>
            <div class="text-center mt-3">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">← Back</a>
            </div>
        @endif

        </div>
    </div>
</div>


<!-- CHOOSE LAB MODAL -->
<div class="modal fade" id="chooseLabModal" tabindex="-1" aria-labelledby="chooseLabModalLabel" aria-hidden="true">
  <div class="modal-dialog choose-lab-modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="chooseLabModalLabel">
            <i class="fa-solid fa-flask-vial me-2"></i> Select Certified Lab
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3" id="availableLabsContainer">
          <div class="text-center py-4">
              <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
              </div>
              <p class="text-muted mt-2">Finding available labs...</p>
          </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" onclick="applySelectedLab()">Apply Selected Lab</button>
      </div>
    </div>
  </div>
</div>

<!-- CHOOSE PATIENT MODAL -->
<div class="patient-modal" id="patientModal">
    <div class="patient-panel">
        <div class="patient-header">
            <h5 class="fw-bold">Choose patients</h5>
            <span class="close-btn" onclick="closePatientModal()">✕</span>
        </div>

        <p class="note">Only one patient can be selected for this booking.</p>

        <div class="patient-list">
           @if($patients->count())
                @foreach($patients as $patient)
                    <label class="patient-card">
                <input type="radio" name="patient" value="{{ $patient->id }}">

                <div>
                    <div class="fw-bold">
                        {{ $patient->name }}
                        <span class="badge">{{ $patient->relation ?? 'Self' }}</span>
                    </div>

                    <div class="text-muted mb-1">
                        Age: {{ $patient->age }} yrs
                    </div>

                    {{-- TESTS (HIDDEN BY DEFAULT) --}}
                    @if($testsInCart->count())
                <div class="selected-tests mt-2" style="display:none">
                    <ul class="fw-semibold mb-0 ps-3" style="font-size:13px">
                        @foreach($testsInCart as $test)
                            <li>✔ {{ $test }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                </div>
            </label>

                @endforeach
            @else
                <div class="text-muted text-center p-3">
                    No patients found. Please add a patient.
                </div>
            @endif

          <a href="javascript:void(0)" class="add-patient" onclick="showAddPatientForm()">
                    + Add new patient
                </a>
         <button class="select-slot-btn" onclick="confirmPatient()">
            Proceed
        </button>
        </div>

        <!-- ADD PATIENT FORM -->
        <div id="addPatientForm" style="display:none">

            <h6 class="fw-bold mb-3">Add new patient</h6>

            <div class="row g-2">

                <div class="col-6 mb-3">
                            <select name="title" id="title" class="form-select" required>
                                <option value="">Title</option>

                                <!-- Male -->
                                <option value="Mr.">Mr.</option>
                                <option value="Master">Master</option>
                                <option value="Master of">Master of</option>

                                <!-- Female -->
                                <option value="Mrs.">Mrs.</option>
                                <option value="Miss">Miss</option>
                                <option value="Ms.">Ms.</option>
                                <option value="Baby">Baby</option>
                                <option value="Baby of">Baby of</option>

                                <!-- Unknown -->
                                <option value="Dr.">Dr.</option>
                                <option value="Non">Non</option>
                            </select>

                        </div>

                <div class="col-6">
                    <input type="text" id="first_name" class="form-control" placeholder="First Name*">
                </div>

                <div class="col-6">
                    <input type="text" id="middle_name" class="form-control" placeholder="Middle Name">
                </div>

                <div class="col-6">
                    <input type="text" id="last_name" class="form-control" placeholder="Last Name*">
                </div>

                <div class="col-6">
                    <select id="gender" class="form-control">
                        <option value="">Gender*</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="col-6">
                    <select id="age_input_method" class="form-control">
                        <option value="dob" selected>Enter by DOB</option>
                        <option value="age">Enter by Age</option>
                    </select>
                </div>

                <div class="col-6">
                    <input type="date" id="dob" class="form-control" placeholder="Date of Birth*">
                </div>

                <div class="col-6">
                    <input type="number" id="age" class="form-control" placeholder="Age*" readonly>
                </div>

                <div class="col-6">
                    <select id="age_unit" class="form-control" disabled>
                        <option value="Years" selected>Years</option>
                        <option value="Months">Months</option>
                        <option value="Days">Days</option>
                    </select>
                </div>

                <div class="col-6">
                    <input type="email" id="email" class="form-control" placeholder="Email (optional)">
                </div>

                <div class="col-6">
                    <input type="text" id="mobile" class="form-control" placeholder="Mobile (optional)">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3 mb-3">
                <button class="btn btn-light " onclick="hideAddPatientForm()">Cancel</button>
                <button class="btn btn-success" onclick="savePatient()">Save</button>
            </div>

        </div>   
    </div>
</div>
<!-- CHOOSE ADDRESS MODAL -->
<div class="patient-modal" id="addressModal">
    <div class="patient-panel">
        <div class="patient-header">
            <h5 class="fw-bold">Choose Address</h5>
            <span class="close-btn" onclick="closeAddressModal()">✕</span>
        </div>

        <div class="address-list"></div>

        <a href="javascript:void(0)" class="add-patient" onclick="showAddAddressForm()">
            + Add new address
        </a>

        <div id="addAddressForm" style="display:none">

            <input type="hidden" id="address_patient_id">

            <div class="mb-2">
                <input type="text" id="address_tag" class="form-control" placeholder="Tag (Home / Office)">
            </div>

            <div class="mb-2">
                <textarea id="full_address" class="form-control" placeholder="Full Address"></textarea>
            </div>

            <div class="mb-2">
                <input type="text" id="city" class="form-control" placeholder="City">
            </div>

            <div class="mb-2">
                <input type="text" id="pin_code" class="form-control" placeholder="Pin Code">
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-light" onclick="hideAddAddressForm()">Cancel</button>
                <button class="btn btn-success" onclick="saveAddress()">Save Address</button>
            </div>
        </div>   
        <button class="select-slot-btn" id="confirmAddressBtn" onclick="confirmAddress()">Continue to Checkout</button>
    </div>
    
</div>


@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var chooseLabModal = document.getElementById('chooseLabModal');
    if(chooseLabModal) {
        chooseLabModal.addEventListener('show.bs.modal', function (event) {
            fetchAvailableLabs();
        });
    }
});

function fetchAvailableLabs() {
    const container = document.getElementById('availableLabsContainer');
    container.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-2">Finding available labs...</p>
        </div>
    `;

    fetch("{{ route('cart.availableLabs') }}")
        .then(res => res.json())
        .then(data => {
            if (!data.labs || data.labs.length === 0) {
                container.innerHTML = `<p class="text-danger text-center">No labs found that offer all the items in your cart.</p>`;
                return;
            }

            let html = '<div class="lab-options-list">';
            data.labs.forEach((lab, index) => {
                const isChecked = index === 0 ? 'checked' : '';
                html += `
                    <label class="choose-lab-card">
                        <input class="form-check-input flex-shrink-0" type="radio" name="selected_lab_id" value="${lab.id}" ${isChecked} style="font-size: 1.25em; cursor: pointer;">
                        <div class="lab-icon-box">
                            <i class="fa-solid fa-hospital"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0 pe-2">
                            <h6 class="mb-1 fw-bold text-dark text-truncate">${escapeHtml(lab.name)}</h6>
                            <p class="mb-0 text-muted small"><i class="fa-solid fa-location-dot text-primary me-1"></i> ${escapeHtml(lab.address || 'Certified Lab')}</p>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="fw-bold fs-5 text-primary">₹${lab.total_offer_price}</span>
                            ${lab.total_mrp_price > lab.total_offer_price ? `<br><small class="text-decoration-line-through text-muted">₹${lab.total_mrp_price}</small>` : ''}
                        </div>
                    </label>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = `<p class="text-danger text-center py-3">Error fetching labs. Please try again.</p>`;
        });
}

function applySelectedLab() {
    const selected = document.querySelector('input[name="selected_lab_id"]:checked');
    if (!selected) {
        alert('Please select a lab first.');
        return;
    }

    fetch("{{ route('cart.applyLab') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ lab_id: selected.value })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Failed to apply lab.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred. Please try again.');
    });
}

function openPatientModal() {
    document.getElementById('patientModal').style.display = 'flex';
}

function closePatientModal() {
    document.getElementById('patientModal').style.display = 'none';
}

let selectedPatientId = null;
function confirmPatient() {
    let patient = document.querySelector('input[name="patient"]:checked');

    if (!patient) {
        alert('Please select a patient');
        return;
    }

    selectedPatientId = patient.value;

    fetch("{{ route('cart.select.patient') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ patient_id: selectedPatientId })
    })
    .then(async res => {
        if (!res.ok) {
            const text = await res.text(); // 👈 capture HTML error
            console.error('Server error:', text);
            throw new Error('Server error');
        }
        return res.json();
    })
    .then(() => loadAddresses(selectedPatientId))
    .then(() => {
        closePatientModal();
        openAddressModal();
    })
    .catch(err => {
        console.error(err);
        alert('Unable to select patient. Please try again.');
    });
}


function openAddressModal() {
    document.getElementById('addressModal').style.display = 'flex';
}

function closeAddressModal() {
    document.getElementById('addressModal').style.display = 'none';
}

function loadAddresses(patientId) {
    document.getElementById('address_patient_id').value = patientId;

    return fetch(`/patient/${patientId}/addresses`)
        .then(res => res.json())
        .then(addresses => {

            let html = '';

            if (!addresses.length) {
                html = `<p class="text-muted text-center">No address found</p>`;
                document.getElementById('confirmAddressBtn').style.display = 'none';
            } else {
                document.getElementById('confirmAddressBtn').style.display = 'block';
            }

            addresses.forEach(address => {
                html += `
                <label class="patient-card">
                    <input type="radio"
                           name="address"
                           value="${address.id}"
                           ${address.is_default ? 'checked' : ''}>

                    <div>
                        <div class="fw-bold">
                            ${address.tag}
                            ${
                                address.source === 'patient'
                                    ? '<span class="badge ms-1">Primary</span>'
                                    : ''
                            }
                        </div>
                        <div class="text-muted small">
                            ${address.full_address}, ${address.city} - ${address.pin_code}
                        </div>
                    </div>
                </label>`;
            });

            document.querySelector('.address-list').innerHTML = html;
        });
}

function showAddAddressForm() {
    document.querySelector('.address-list').style.display = 'none';
    document.getElementById('addAddressForm').style.display = 'block';
    document.getElementById('confirmAddressBtn').style.display = 'none';
}

function hideAddAddressForm() {
    document.querySelector('.address-list').style.display = 'block';
    document.getElementById('addAddressForm').style.display = 'none';
    document.getElementById('confirmAddressBtn').style.display = 'block';
}

function saveAddress() {
    fetch("{{ route('addresses.store.ajax') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            patient_id: document.getElementById('address_patient_id').value,
            tag: document.getElementById('address_tag').value,
            full_address: document.getElementById('full_address').value,
            city: document.getElementById('city').value,
            pin_code: document.getElementById('pin_code').value
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            hideAddAddressForm();
            loadAddresses(selectedPatientId);
        }
    });
}

document.addEventListener('change', function (e) {
    if (e.target.name === 'patient') {

        // Hide all test sections
        document.querySelectorAll('.selected-tests').forEach(el => {
            el.style.display = 'none';
        });

        // Show only selected patient's tests
        const card = e.target.closest('.patient-card');
        const tests = card.querySelector('.selected-tests');

        if (tests) {
            tests.style.display = 'block';
        }
    }
});


function showAddPatientForm() {
    document.querySelector('.patient-list').style.display = 'none';
    document.getElementById('addPatientForm').style.display = 'block';
}

function hideAddPatientForm() {
    document.querySelector('.patient-list').style.display = 'block';
    document.getElementById('addPatientForm').style.display = 'none';
}

function savePatient() {
    fetch("{{ route('patients.store.ajax') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            title: document.getElementById('title').value,
            first_name: document.getElementById('first_name').value,
            middle_name: document.getElementById('middle_name')?.value ?? '',
            last_name: document.getElementById('last_name').value,
            gender: document.getElementById('gender').value,
            dob: document.getElementById('dob').value,
            email: document.getElementById('email')?.value ?? '',
            mobile: document.getElementById('mobile')?.value ?? '',
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // prepend new patient
            document.querySelector('.patient-list').insertAdjacentHTML('afterbegin', data.html);
            hideAddPatientForm();
        } else {
            alert(data.message);
        }
    });
}

function syncAgeAndDob() {
    const method = document.getElementById("age_input_method").value;
    const dobInput = document.getElementById("dob");
    const ageInput = document.getElementById("age");
    const ageUnitSelect = document.getElementById("age_unit");

    if (method === "dob") {
        dobInput.readOnly = false;
        dobInput.disabled = false;
        dobInput.style.pointerEvents = "auto";
        
        ageInput.readOnly = true;
        ageUnitSelect.disabled = true;
        
        const dobVal = dobInput.value;
        if (dobVal) {
            const parts = dobVal.split('-').map(Number);
            if (parts.length === 3) {
                const dob = new Date(parts[0], parts[1] - 1, parts[2]);
                const today = new Date();
                let years = today.getFullYear() - dob.getFullYear();
                let months = today.getMonth() - dob.getMonth();
                let days = today.getDate() - dob.getDate();
                
                if (days < 0) {
                    months--;
                    const prevMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                    days += prevMonth.getDate();
                }
                if (months < 0) {
                    years--;
                    months += 12;
                }
                
                if (years > 0) {
                    ageInput.value = years;
                    ageUnitSelect.value = "Years";
                } else if (months > 0) {
                    ageInput.value = months;
                    ageUnitSelect.value = "Months";
                } else {
                    ageInput.value = days >= 0 ? days : 0;
                    ageUnitSelect.value = "Days";
                }
            }
        } else {
            ageInput.value = '';
        }
    } else {
        dobInput.readOnly = true;
        dobInput.style.pointerEvents = "none";
        
        ageInput.readOnly = false;
        ageUnitSelect.disabled = false;
        
        const ageVal = parseInt(ageInput.value);
        const unit = ageUnitSelect.value;
        if (!isNaN(ageVal) && ageVal >= 0) {
            const today = new Date();
            if (unit === "Years") {
                today.setFullYear(today.getFullYear() - ageVal);
            } else if (unit === "Months") {
                today.setMonth(today.getMonth() - ageVal);
            } else if (unit === "Days") {
                today.setDate(today.getDate() - ageVal);
            }
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            dobInput.value = `${yyyy}-${mm}-${dd}`;
        } else {
            dobInput.value = '';
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const ageInputMethod = document.getElementById("age_input_method");
    const dobEl = document.getElementById("dob");
    const ageEl = document.getElementById("age");
    const ageUnitEl = document.getElementById("age_unit");

    if (ageInputMethod && dobEl && ageEl && ageUnitEl) {
        ageInputMethod.addEventListener("change", syncAgeAndDob);
        dobEl.addEventListener("change", syncAgeAndDob);
        ageEl.addEventListener("input", syncAgeAndDob);
        ageUnitEl.addEventListener("change", syncAgeAndDob);
        syncAgeAndDob();
    }
});


function confirmAddress() {
    const address = document.querySelector('input[name="address"]:checked');

    if (!address) {
        alert('Please select an address');
        return;
    }

    fetch("{{ route('cart.select.address') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({
            address_id: address.value
        })
    })
    .then(async res => {
        if (!res.ok) {
            const text = await res.text();
            console.error('Server error:', text);
            throw new Error('Failed to select address');
        }
        return res.json();
    })
    .then(() => {
        window.location.href = "{{ route('checkout') }}";
    })
    .catch(err => {
        console.error(err);
        alert('Unable to proceed to checkout');
    });
}


let currentCartFilter = 'all';

function updateBulkScheduleUI() {
    const allTests = document.querySelectorAll('.cart-test');
    let visibleCount = 0;

    allTests.forEach(test => {
        const checkedRadio = test.querySelector('input[type="radio"]:checked');
        const selectedVal = checkedRadio ? checkedRadio.value : (test.dataset.serviceType || 'Home Visit');
        if (currentCartFilter === 'all' || currentCartFilter === selectedVal) {
            visibleCount++;
        }
    });

    const headingEl = document.getElementById('bulkScheduleHeading');
    const badgeEl = document.getElementById('bulkTargetBadge');
    const subtitleEl = document.getElementById('bulkScheduleSubtitle');
    const btnTextEl = document.getElementById('bulkApplyBtnText');
    const btnEl = document.getElementById('bulkApplyBtn');

    if (currentCartFilter === 'Home Visit') {
        if (headingEl) headingEl.textContent = 'Schedule Collection for Home Visit';
        if (badgeEl) badgeEl.textContent = `${visibleCount} Items`;
        if (subtitleEl) subtitleEl.textContent = 'Set date & time once for all home visit items';
        if (btnTextEl) btnTextEl.textContent = `Apply to Home Visit (${visibleCount})`;
    } else if (currentCartFilter === 'Lab Visit') {
        if (headingEl) headingEl.textContent = 'Schedule Collection for Lab Visit';
        if (badgeEl) badgeEl.textContent = `${visibleCount} Items`;
        if (subtitleEl) subtitleEl.textContent = 'Set date & time once for all lab visit items';
        if (btnTextEl) btnTextEl.textContent = `Apply to Lab Visit (${visibleCount})`;
    } else {
        if (headingEl) headingEl.textContent = 'Schedule Collection for All Items';
        if (badgeEl) badgeEl.textContent = `${visibleCount} Items`;
        if (subtitleEl) subtitleEl.textContent = 'Set date & time once for all items';
        if (btnTextEl) btnTextEl.textContent = `Apply to All (${visibleCount})`;
    }

    if (btnEl) {
        btnEl.disabled = (visibleCount === 0);
        btnEl.style.opacity = (visibleCount === 0) ? '0.6' : '1';
        btnEl.style.cursor = (visibleCount === 0) ? 'not-allowed' : 'pointer';
    }
}

function focusBulkSchedule() {
    const card = document.getElementById('bulkScheduleCard');
    const dateInput = document.getElementById('bulkCollectionDate');
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.style.transform = 'scale(1.02)';
        card.style.boxShadow = '0 6px 20px rgba(2, 132, 199, 0.25)';
        setTimeout(() => {
            card.style.transform = 'scale(1)';
            card.style.boxShadow = '0 2px 10px rgba(2, 132, 199, 0.06)';
            if (dateInput) dateInput.focus();
        }, 300);
    }
}

function applyBulkSchedule() {
    const dateInput = document.getElementById('bulkCollectionDate');
    const timeInput = document.getElementById('bulkCollectionTime');
    const dateWrapper = document.getElementById('bulkDateWrapper');
    const timeWrapper = document.getElementById('bulkTimeWrapper');
    const successMsg = document.getElementById('bulkScheduleSuccessMsg');
    const successText = document.getElementById('bulkSuccessText');

    if (dateWrapper) dateWrapper.classList.remove('field-error');
    if (timeWrapper) timeWrapper.classList.remove('field-error');

    const dateVal = dateInput ? dateInput.value.trim() : '';
    const timeVal = timeInput ? timeInput.value.trim() : '';

    if (!dateVal && !timeVal) {
        if (dateWrapper) dateWrapper.classList.add('field-error');
        if (timeWrapper) timeWrapper.classList.add('field-error');
        alert('Please select a collection date and/or time slot first.');
        return;
    }

    const allTests = document.querySelectorAll('.cart-test');
    const targetCartIds = [];

    allTests.forEach(test => {
        const checkedRadio = test.querySelector('input[type="radio"]:checked');
        const selectedVal = checkedRadio ? checkedRadio.value : (test.dataset.serviceType || 'Home Visit');

        if (currentCartFilter === 'all' || currentCartFilter === selectedVal) {
            const testId = test.dataset.testId;
            targetCartIds.push(testId);

            // Update item DOM fields
            const itemDate = test.querySelector('.collection-date');
            const itemTime = test.querySelector('.collection-time');

            if (dateVal && itemDate) {
                itemDate.value = dateVal;
                itemDate.closest('.schedule-input')?.classList.remove('field-error');
            }
            if (timeVal && itemTime) {
                itemTime.value = timeVal;
                itemTime.closest('.schedule-input')?.classList.remove('field-error');
            }

            // Remove any field errors from this test's schedule box
            if (dateVal && timeVal) {
                test.querySelectorAll('.schedule-card .error-text').forEach(el => el.remove());
            }
        }
    });

    if (targetCartIds.length === 0) {
        alert('No items match the current filter to schedule.');
        return;
    }

    // Persist via Batch AJAX
    fetch("{{ route('cart.update.batch-slots') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            cart_ids: targetCartIds,
            collection_date: dateVal || null,
            collection_time: timeVal || null
        })
    })
    .then(res => res.json())
    .then(data => {
        if (successMsg) {
            const filterLabel = currentCartFilter === 'all' ? 'all' : currentCartFilter;
            if (successText) {
                successText.textContent = `✓ Schedule successfully applied to ${targetCartIds.length} ${filterLabel} item(s)!`;
            }
            successMsg.style.display = 'block';
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 3500);
        }
    })
    .catch(err => {
        console.error('Batch slot update error:', err);
    });
}

function copyScheduleToAll(sourceCartId) {
    const testRow = document.querySelector(`[data-test-id="${sourceCartId}"]`);
    if (!testRow) return;

    const itemDate = testRow.querySelector('.collection-date')?.value ?? '';
    const itemTime = testRow.querySelector('.collection-time')?.value ?? '';

    if (!itemDate && !itemTime) {
        alert('Please enter a date and/or time for this item first to apply to all.');
        return;
    }

    const bulkDate = document.getElementById('bulkCollectionDate');
    const bulkTime = document.getElementById('bulkCollectionTime');

    if (bulkDate && itemDate) bulkDate.value = itemDate;
    if (bulkTime && itemTime) bulkTime.value = itemTime;

    applyBulkSchedule();
}

function refreshCartFilterCounts() {
    const allTests = document.querySelectorAll('.cart-test');
    let countAll = allTests.length;
    let countHome = 0;
    let countLab = 0;

    allTests.forEach(test => {
        const testId = test.dataset.testId;
        const hiddenInput = test.querySelector(`input[name="service_type_${testId}"]`);
        const checkedRadio = test.querySelector('input[type="radio"]:checked');
        const selectedVal = (hiddenInput ? hiddenInput.value : (checkedRadio ? checkedRadio.value : test.dataset.serviceType)) || 'Home Visit';

        if (selectedVal === 'Home Visit') {
            countHome++;
        } else if (selectedVal === 'Lab Visit') {
            countLab++;
        }
    });

    const elAll = document.getElementById('filterCountAll');
    const elHome = document.getElementById('filterCountHome');
    const elLab = document.getElementById('filterCountLab');

    if (elAll) elAll.textContent = countAll;
    if (elHome) elHome.textContent = countHome;
    if (elLab) elLab.textContent = countLab;

    updateBulkScheduleUI();
}

function filterCartByService(filterType, btnEl = null) {
    currentCartFilter = filterType;

    // Update active filter pill
    document.querySelectorAll('.cart-filter-btn').forEach(btn => btn.classList.remove('active'));
    if (btnEl) {
        btnEl.classList.add('active');
    } else {
        const matchingBtn = document.querySelector(`.cart-filter-btn[data-filter="${filterType}"]`);
        if (matchingBtn) matchingBtn.classList.add('active');
    }

    const allTests = document.querySelectorAll('.cart-test');
    let visibleCount = 0;

    allTests.forEach(test => {
        const testId = test.dataset.testId;
        const hiddenInput = test.querySelector(`input[name="service_type_${testId}"]`);
        const checkedRadio = test.querySelector('input[type="radio"]:checked');
        const selectedVal = (hiddenInput ? hiddenInput.value : (checkedRadio ? checkedRadio.value : test.dataset.serviceType)) || 'Home Visit';

        if (filterType === 'all') {
            test.style.display = 'flex';
            visibleCount++;
        } else if (filterType === selectedVal) {
            test.style.display = 'flex';
            visibleCount++;
        } else {
            test.style.display = 'none';
        }
    });

    const emptyMsg = document.getElementById('filterEmptyMessage');
    if (emptyMsg) {
        emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    refreshCartFilterCounts();
}

function setAllCartService(serviceType) {
    const allTests = document.querySelectorAll('.cart-test');
    let updatedCount = 0;

    allTests.forEach(test => {
        const testId = test.dataset.testId;
        const hiddenInput = test.querySelector(`input[name="service_type_${testId}"]`);
        const targetRadio = test.querySelector(`input[name="service_type_${testId}"][value="${serviceType}"]`);
        if (hiddenInput) {
            hiddenInput.value = serviceType;
            test.dataset.serviceType = serviceType;
            updateTestSlot(testId);
            updatedCount++;
        } else if (targetRadio) {
            targetRadio.checked = true;
            test.dataset.serviceType = serviceType;
            updateTestSlot(testId);
            updatedCount++;
        }
    });

    refreshCartFilterCounts();

    // Re-apply current filter smoothly
    filterCartByService(currentCartFilter, document.querySelector(`.cart-filter-btn[data-filter="${currentCartFilter}"]`));
}

function validateCartAndProceed() {

    let hasError = false;

    // Reset errors
    document.querySelectorAll('.field-error').forEach(el => el.classList.remove('field-error'));
    document.querySelectorAll('.error-text').forEach(el => el.remove());

    document.querySelectorAll('.cart-test').forEach(test => {

        /* ---------- DATE ---------- */
        let dateInput = test.querySelector('.collection-date');
        if (!dateInput.value) {
            hasError = true;
            dateInput.closest('.schedule-input').classList.add('field-error');
        }

        /* ---------- TIME ---------- */
        let timeInput = test.querySelector('.collection-time');
        if (!timeInput.value) {
            hasError = true;
            timeInput.closest('.schedule-input').classList.add('field-error');
        }

        /* ---------- DATE + TIME MESSAGE ---------- */
        if (!dateInput.value || !timeInput.value) {
            let scheduleCard = test.querySelector('.schedule-card');
            scheduleCard.insertAdjacentHTML(
                'beforeend',
                '<div class="error-text">Please select date and time</div>'
            );
        }

    });

    if (hasError) {
        // If there's an error, ensure all items are visible so the user can see which fields need attention
        filterCartByService('all', document.querySelector('.cart-filter-btn[data-filter="all"]'));
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
    }

    // ✅ All tests valid
    openPatientModal();
}


function updateTestSlot(cartId) {

    const testRow = document.querySelector(`[data-test-id="${cartId}"]`);
    if (!testRow) return;

    const hiddenInput = testRow.querySelector(`input[name="service_type_${cartId}"]`);
    const radioInput = testRow.querySelector('input[type="radio"]:checked');
    const service = (hiddenInput ? hiddenInput.value : (radioInput ? radioInput.value : testRow.dataset.serviceType)) ?? null;
    const date = testRow.querySelector('.collection-date')?.value ?? null;
    const time = testRow.querySelector('.collection-time')?.value ?? null;

    if (service) {
        testRow.dataset.serviceType = service;
    }

    refreshCartFilterCounts();

    // If a filter is currently active (e.g. Home Visit or Lab Visit), update item visibility accordingly
    if (currentCartFilter !== 'all') {
        if (service && service !== currentCartFilter) {
            testRow.style.display = 'none';
        } else {
            testRow.style.display = 'flex';
        }
        const visibleTests = Array.from(document.querySelectorAll('.cart-test')).filter(t => t.style.display !== 'none');
        const emptyMsg = document.getElementById('filterEmptyMessage');
        if (emptyMsg) {
            emptyMsg.style.display = visibleTests.length === 0 ? 'block' : 'none';
        }
    }

    fetch("{{ route('cart.update.slot') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            cart_id: cartId,
            service_type: service,
            collection_date: date,
            collection_time: time
        })
    });
}

document.addEventListener('DOMContentLoaded', function() {
    refreshCartFilterCounts();
});
</script>
@endsection
