<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Invoice - Booking #{{ $booking->order_id ?? $booking->id }}</title>
    <style>
        /* Exact A4 Portrait Dimensions */
        @page {
            size: A4 portrait;
            margin: 6mm 8mm 6mm 8mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #525659; /* Standard PDF viewer backdrop */
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            line-height: 1.35;
            color: #0f172a;
        }

        /* Screen Toolbar */
        @media screen {
            .screen-toolbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 48px;
                background-color: #1e293b;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 20px;
                z-index: 99999;
                box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                color: #ffffff;
            }
            .screen-toolbar .title {
                font-size: 13px;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .screen-toolbar .actions {
                display: flex;
                gap: 10px;
            }
            .btn-tool {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 14px;
                border-radius: 4px;
                font-size: 12px;
                font-weight: 600;
                border: none;
                cursor: pointer;
                text-decoration: none;
            }
            .btn-print {
                background-color: #2563eb;
                color: #ffffff;
            }
            .btn-print:hover {
                background-color: #1d4ed8;
            }
            .btn-pdf {
                background-color: #475569;
                color: #ffffff;
            }
            .btn-pdf:hover {
                background-color: #334155;
            }
            .btn-close {
                background-color: transparent;
                color: #94a3b8;
                border: 1px solid #475569;
            }
            .btn-close:hover {
                background-color: #334155;
                color: #ffffff;
            }

            .sheet-viewport {
                padding: 64px 0 30px 0;
                display: flex;
                justify-content: center;
            }

            /* Exact Standard A4 Dimensions on Screen */
            .a4-sheet {
                width: 210mm;
                min-height: 297mm;
                max-width: 210mm;
                background: #ffffff;
                padding: 8mm 10mm;
                box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35);
                position: relative;
            }
        }

        /* Print Media Setup */
        @media print {
            .no-print, .screen-toolbar {
                display: none !important;
            }
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 10px !important;
                color: #000000 !important;
            }
            .sheet-viewport {
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
            }
            .a4-sheet {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
            tr {
                page-break-inside: avoid;
            }
        }

        /* DomPDF Compatibility */
        .a4-sheet {
            width: 100%;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 5px;
        }

        th, td {
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* Header Section */
        .header-section {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }
        .header-logo {
            max-height: 24mm;
            max-width: 100%;
            height: auto;
            display: block;
        }
        .lab-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 2px 0;
            letter-spacing: 0.5px;
        }
        .lab-subtitle {
            font-size: 9.5px;
            color: #475569;
            line-height: 1.3;
        }

        /* Invoice Title Bar */
        .invoice-title-bar {
            background-color: #f1f5f9;
            border-left: 4px solid #2563eb;
            padding: 4px 8px;
            margin-bottom: 6px;
        }
        .invoice-title {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .bill-badge {
            display: inline-block;
            background: #2563eb;
            color: #ffffff;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 3px;
            text-transform: uppercase;
            margin-left: 6px;
        }

        /* Information Cards */
        .info-card {
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            background: #ffffff;
            margin-bottom: 6px;
        }
        .info-card table {
            margin-bottom: 0;
        }
        .info-card td {
            padding: 3px 5px;
            font-size: 10px;
            border-bottom: 1px solid #f8fafc;
        }
        .info-card tr:last-child td {
            border-bottom: none;
        }
        .info-label {
            color: #475569;
            font-weight: 600;
            width: 33%;
        }
        .info-value {
            color: #0f172a;
            font-weight: 500;
        }

        /* Section Title */
        .section-title {
            font-size: 10.5px;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 2px;
            margin: 6px 0 4px 0;
        }

        /* Data Tables */
        .data-table {
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            margin-bottom: 6px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 4px 5px;
            border-bottom: 1.5px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
        }
        .data-table th:last-child {
            border-right: none;
        }
        .data-table td {
            padding: 3.5px 5px;
            font-size: 10px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            color: #1e293b;
        }
        .data-table td:last-child {
            border-right: none;
        }
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Summary Box */
        .summary-container {
            width: 100%;
            margin-top: 3px;
            margin-bottom: 6px;
        }
        .summary-table {
            width: 50%;
            margin-left: auto;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            background: #ffffff;
        }
        .summary-table td {
            padding: 3px 6px;
            font-size: 10px;
            border-bottom: 1px solid #f8fafc;
        }
        .summary-table tr:last-child td {
            border-bottom: none;
        }
        .grand-total-row td {
            background-color: #eff6ff;
            font-weight: 700;
            color: #1d4ed8;
            font-size: 11px;
            border-top: 1.5px solid #93c5fd;
            border-bottom: 1.5px solid #93c5fd !important;
        }
        .amount-words-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 3px;
            padding: 4px 6px;
            font-size: 9.5px;
            color: #334155;
            margin-top: 3px;
        }

        .remarks-box {
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            padding: 3px 6px;
            font-size: 9.5px;
            background-color: #f8fafc;
            margin-bottom: 6px;
        }

        /* Signatures */
        .signatures-section {
            margin-top: 16px;
            margin-bottom: 8px;
            width: 100%;
        }
        .sig-block {
            text-align: center;
            padding-top: 18px;
            border-top: 1px dashed #94a3b8;
            font-size: 9.5px;
            font-weight: 600;
            color: #334155;
        }

        /* Footer */
        .footer-section {
            border-top: 1.5px solid #cbd5e1;
            padding-top: 4px;
            margin-top: 6px;
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }
        .footer-logo {
            max-height: 11mm;
            max-width: 100%;
            height: auto;
            margin-bottom: 3px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: 700; }
        .font-semibold { font-weight: 600; }
    </style>
</head>
<body>

@php
    $printHeader = \App\Models\LabPrintSetting::where('lab_id', $booking->lab_center_id)->first();
    $labCenter = $booking->labCenter;
    $labName = $printHeader->lab_name ?? ($labCenter->name ?? 'PS PATHLAB & DIAGNOSTICS');

    // Number to words helper
    $subTotal = (float) ($booking->sub_total ?? 0);
    $totalMrp = (float) ($booking->total_mrp ?? $subTotal);
    $totalDiscount = max(0, $totalMrp - $subTotal);
    $paidAmount = $subTotal;
    $dueAmount = max(0, (float)($booking->due_amount ?? 0));

    $subTotalWords = '';
    try {
        if (class_exists('\NumberFormatter')) {
            $formatter = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
            $subTotalWords = $formatter->format($subTotal);
        }
    } catch (\Throwable $e) {
        $subTotalWords = '';
    }
    if (empty($subTotalWords)) {
        $subTotalWords = number_format($subTotal, 2);
    }

    $billPrefix = $booking->billing_type === 'cash' ? 'PCS' : ($booking->billing_type === 'credit' ? 'PCR' : 'INV-');
    $billNumber = $billPrefix . ($booking->order_id ?? $booking->id);
@endphp

<!-- Screen Fixed Toolbar -->
<div class="screen-toolbar no-print">
    <div class="title">
        <span>🖨 Patient Invoice</span>
        <span style="background: #3b82f6; padding: 2px 7px; border-radius: 3px; font-size: 11px;">#{{ $billNumber }}</span>
    </div>
    <div class="actions">
        <button class="btn-tool btn-print" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Print (Ctrl+P)
        </button>
        <a class="btn-tool btn-pdf" href="{{ route('bookings.printPdf', $booking->id) }}" target="_blank">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            Download PDF
        </a>
        <button class="btn-tool btn-close" onclick="window.close()">✕ Close</button>
    </div>
</div>

<div class="sheet-viewport">
    <div class="a4-sheet">

        <!-- Lab Header -->
        <div class="header-section">
            @if(!empty($printHeader?->header_logo))
                <div style="text-align: center;">
                    <img src="{{ asset('storage/' . $printHeader->header_logo) }}" class="header-logo" alt="Lab Header">
                </div>
            @else
                <table style="width: 100%; border: none;">
                    <tr>
                        <td style="width: 60%; vertical-align: middle;">
                            <h1 class="lab-title">{{ $labName }}</h1>
                            <div class="lab-subtitle">
                                Complete Diagnostic & Pathology Services<br>
                                {{ $labCenter->address ?? 'Main Branch' }}{{ !empty($labCenter->city) ? ', ' . $labCenter->city : '' }}{{ !empty($labCenter->pincode) ? ' - ' . $labCenter->pincode : '' }}
                            </div>
                        </td>
                        <td style="width: 40%; vertical-align: middle; text-align: right;" class="lab-subtitle">
                            @if(!empty($labCenter->office_phone) || !empty($labCenter->center_phone_number))
                                <strong>Phone:</strong> {{ $labCenter->office_phone ?? $labCenter->center_phone_number }}<br>
                            @endif
                            @if(!empty($labCenter->office_email))
                                <strong>Email:</strong> {{ $labCenter->office_email }}<br>
                            @endif
                            @if(!empty($labCenter->website_link))
                                <strong>Web:</strong> {{ $labCenter->website_link }}
                            @endif
                        </td>
                    </tr>
                </table>
            @endif
        </div>

        <!-- Invoice Title Bar -->
        <div class="invoice-title-bar">
            <table style="width: 100%; margin: 0; border: none;">
                <tr>
                    <td style="vertical-align: middle;">
                        <span class="invoice-title">Outpatient Bill / Invoice</span>
                        <span class="bill-badge">{{ ucfirst($booking->billing_type ?? 'Cash') }}</span>
                    </td>
                    <td style="vertical-align: middle; text-align: right; font-size: 10.5px; font-weight: 600; color: #1e293b;">
                        Bill No: <span style="color: #2563eb;">{{ $billNumber }}</span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Patient & Bill Details Grid -->
        <table style="width: 100%; border: none; margin-bottom: 6px;">
            <tr>
                <!-- Left: Patient Details -->
                <td style="width: 52%; padding-right: 5px;">
                    <div class="info-card">
                        <table style="width: 100%;">
                            <tr>
                                <td class="info-label">Patient Name:</td>
                                <td class="info-value font-bold">
                                    {{ trim(($booking->patient->title ?? '') . ' ' . ($booking->patient->first_name ?? '') . ' ' . ($booking->patient->middle_name ?? '') . ' ' . ($booking->patient->last_name ?? '')) ?: 'N/A' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="info-label">UHID:</td>
                                <td class="info-value font-semibold">{{ $booking->patient->uhid ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Age / Gender:</td>
                                <td class="info-value">
                                    {{ $booking->patient->age ?? '-' }} Y / {{ ucfirst($booking->patient->gender ?? '-') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="info-label">Contact No:</td>
                                <td class="info-value">{{ $booking->patient->mobile ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Ref Doctor:</td>
                                <td class="info-value">{{ ucfirst($booking->doctor->name ?? 'Self') }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Address:</td>
                                <td class="info-value">
                                    {{ $booking->patient->full_address ?? '-' }}{{ $booking->patient->city ? ', ' . $booking->patient->city : '' }}{{ $booking->patient->pin_code ? ' - ' . $booking->patient->pin_code : '' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>

                <!-- Right: Bill Info -->
                <td style="width: 48%; padding-left: 5px;">
                    <div class="info-card">
                        <table style="width: 100%;">
                            <tr>
                                <td class="info-label">Bill Date:</td>
                                <td class="info-value">
                                    {{ \Carbon\Carbon::parse($booking->created_at)->setTimezone('Asia/Kolkata')->format('d/m/Y, h:i A') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="info-label">Print Date:</td>
                                <td class="info-value">
                                    {{ \Carbon\Carbon::now('Asia/Kolkata')->format('d/m/Y, h:i A') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="info-label">Center:</td>
                                <td class="info-value">
                                    {{ $booking->collectioncentre->centre_name ?? 'Main Lab' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="info-label">Collection Boy:</td>
                                <td class="info-value">
                                    {{ ucfirst($booking->collectionboy->full_name ?? '-') }}
                                </td>
                            </tr>
                            @if(!empty($booking->client))
                            <tr>
                                <td class="info-label">Client Name:</td>
                                <td class="info-value">
                                    {{ $booking->client->client_name ?? 'N/A' }}
                                </td>
                            </tr>
                            @endif
                            @if(!empty($booking->discount_note))
                            <tr>
                                <td class="info-label">Scheme / Note:</td>
                                <td class="info-value">
                                    {{ $booking->discount_note }}
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Test & Package Details -->
        <div class="section-title">Test & Investigation Details</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 6%; text-align: center;">#</th>
                    <th style="width: 44%; text-align: left;">Test / Package Name</th>
                    <th style="width: 14%; text-align: left;">Code</th>
                    <th style="width: 12%; text-align: left;">Type</th>
                    <th style="width: 6%; text-align: center;">Qty</th>
                    <th style="width: 9%; text-align: right;">MRP (₹)</th>
                    <th style="width: 9%; text-align: right;">Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($booking->bookingTests as $test)
                    <tr>
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                        <td>
                            @if ($test->type === 'test')
                                <strong style="color: #0f172a;">{{ ucfirst(optional($test->test)->test_name ?? 'N/A') }}</strong>
                            @elseif ($test->type === 'package')
                                <strong style="color: #0f172a;">{{ ucfirst(optional($test->package)->package_name ?? 'N/A') }}</strong>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if ($test->type === 'test')
                                {{ optional($test->test)->test_code ?? '-' }}
                            @elseif ($test->type === 'package')
                                {{ optional($test->package)->package_code ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ ucfirst($test->type ?? 'Test') }}</td>
                        <td style="text-align: center;">1</td>
                        <td style="text-align: right;">{{ number_format($test->mrp, 2) }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ number_format($test->final_price, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748b; padding: 8px;">No tests recorded for this booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Summary Box -->
        <div class="summary-container">
            <table class="summary-table">
                <tr>
                    <td class="text-left font-semibold">Gross Amount:</td>
                    <td class="text-right">₹{{ number_format($totalMrp, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-left font-semibold">Total Discount:</td>
                    <td class="text-right" style="color: #dc2626;">- ₹{{ number_format($totalDiscount, 2) }}</td>
                </tr>
                <tr class="grand-total-row">
                    <td class="text-left font-bold">Grand Total (Net):</td>
                    <td class="text-right font-bold">₹{{ number_format($subTotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-left font-semibold">Amount Collected:</td>
                    <td class="text-right" style="color: #16a34a; font-weight: 600;">₹{{ number_format($paidAmount, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-left font-semibold">Balance Due:</td>
                    <td class="text-right">₹{{ number_format($dueAmount, 2) }}</td>
                </tr>
            </table>

            <div class="amount-words-box">
                <strong>Amount in Words:</strong> {{ ucfirst($subTotalWords) }} Rupees Only
            </div>
        </div>

        <!-- Payment Details (if any) -->
        @if($booking->payments && $booking->payments->isNotEmpty())
            <div class="section-title">Payment & Receipt Details</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 8%; text-align: center;">#</th>
                        <th style="width: 28%; text-align: left;">Receipt No.</th>
                        <th style="width: 26%; text-align: left;">Date & Time</th>
                        <th style="width: 20%; text-align: left;">Payment Mode</th>
                        <th style="width: 18%; text-align: right;">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($booking->payments as $payment)
                        <tr>
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td class="font-semibold">{{ $payment->receipt_number ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->created_at)->setTimezone('Asia/Kolkata')->format('d/m/Y, h:i A') }}</td>
                            <td>{{ ucfirst($payment->payment_type ?? 'Cash') }}</td>
                            <td style="text-align: right; font-weight: 600;">₹{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Remarks (if any) -->
        @php
            $remark = $booking->payments->pluck('payment_remarks')->filter()->first() ?? $booking->payment_remarks;
        @endphp
        @if(!empty($remark))
            <div class="remarks-box">
                <strong>Bill Remark:</strong> {{ $remark }}
            </div>
        @endif

        <!-- Client GST Details (if any) -->
        @if(!empty($booking->client) && (!empty($booking->client->gst_no) || !empty($booking->client->address)))
            <div class="remarks-box">
                <strong>Client:</strong> {{ $booking->client->client_name }} 
                @if(!empty($booking->client->gst_no)) | <strong>GSTIN:</strong> {{ $booking->client->gst_no }} @endif
                @if(!empty($booking->client->address)) | <strong>Address:</strong> {{ $booking->client->address }} @endif
            </div>
        @endif

        <!-- Signatures Block -->
        <table class="signatures-section" style="border: none;">
            <tr>
                <td style="width: 33%; padding: 0 10px;">
                    <div class="sig-block">
                        {{ ucfirst($booking->createdBy->name ?? 'Staff') }}<br>
                        <span style="font-weight: 400; color: #64748b;">Prepared By</span>
                    </div>
                </td>
                <td style="width: 34%; padding: 0 10px;">
                    <div class="sig-block">
                        Cashier Desk<br>
                        <span style="font-weight: 400; color: #64748b;">Cashier / Billing</span>
                    </div>
                </td>
                <td style="width: 33%; padding: 0 10px;">
                    <div class="sig-block">
                        Authorized Signatory<br>
                        <span style="font-weight: 400; color: #64748b;">For {{ $labName }}</span>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer-section">
            @if(!empty($printHeader?->footer_logo))
                <div>
                    <img src="{{ asset('storage/' . $printHeader->footer_logo) }}" class="footer-logo" alt="Footer Logo">
                </div>
            @endif
            <div>Thank you for visiting {{ $labName }}. Wishing you good health!</div>
            <div style="font-size: 8px; margin-top: 2px; color: #94a3b8;">
                * This is a computer-generated bill/receipt and requires no physical stamp or signature for validation.
            </div>
        </div>

    </div>
</div>

<!-- Auto Direct Print Trigger -->
<script>
    window.addEventListener('DOMContentLoaded', function () {
        // Automatically open the native system print dialog immediately
        setTimeout(function () {
            window.print();
        }, 350);
    });
</script>

</body>
</html>
