<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Report</title>
<style>
    @page {
        size: A4 portrait;
        margin: 10mm 12mm 15mm 12mm;
    }
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.4;
        color: #000;
        margin: 0;
        padding: 0;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    .print-btn-container {
        text-align: right;
        margin-bottom: 12px;
    }
    .print-btn {
        background: #0d6efd;
        color: #fff;
        border: none;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
    }
    @media print {
        .print-btn-container {
            display: none !important;
        }
        body {
            margin: 0;
            padding: 0;
        }
        tr {
            page-break-inside: avoid;
        }
    }
    table {
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin-bottom: 6px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
    th, td {
        padding: 3px 6px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .bordered-table th {
        border-top: 2px solid #000;
        border-bottom: 2px solid #000;
        text-align: left;
        background-color: #f8f9fa;
        font-weight: bold;
    }
    .bordered-table td {
        border-bottom: 1px solid #e5e7eb;
    }
    .bordered-table tbody tr:last-child td {
        border-bottom: 1px solid #000;
    }
    .section-title {
        font-size: 12px;
        font-weight: bold;
        margin: 10px 0 4px 0;
        border-bottom: 1px solid #000;
        padding-bottom: 2px;
    }
    .summary-table {
        width: 50%;
        margin-left: auto;
        border-top: 2px solid #000;
        border-bottom: 2px solid #000;
        margin-top: 8px;
    }
    .summary-table td {
        padding: 3px 6px;
    }
    .header-box {
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 8px;
        margin-bottom: 10px;
    }
    .header-logo {
        max-height: 28mm;
        max-width: 100%;
        height: auto;
    }
    .footer-box {
        text-align: center;
        border-top: 2px solid #000;
        padding-top: 6px;
        margin-top: 15px;
        font-size: 10px;
    }
</style>
</head>
<body>

<div class="print-btn-container">
    <button class="print-btn" onclick="window.print()">🖨 Print Invoice</button>
</div>

@php
$printHeader = \App\Models\LabPrintSetting::where('lab_id', $booking->lab_center_id)->first();
@endphp

<!-- Header -->
<div class="header-box">
    @if(!empty($printHeader?->header_logo))
        <img src="{{ asset('storage/' . $printHeader->header_logo) }}" class="header-logo">
    @else
        <h2 style="margin: 0; font-size: 18px;">{{ $printHeader->lab_name ?? 'PS PATHLAB' }}</h2>
    @endif  
</div>

<main>
    <!-- Patient & Invoice Meta (2-column table layout for 100% width reliability) -->
    <table style="width: 100%; border: none; margin-bottom: 10px;">
        <tr>
            <!-- Left: Patient Details -->
            <td style="width: 56%; padding-right: 10px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 32%;"><strong>Name:</strong></td>
                        <td>{{ $booking->patient->title }} {{ $booking->patient->first_name }} {{ $booking->patient->middle_name }} {{ $booking->patient->last_name }}</td>
                    </tr>
                    <tr>
                        <td><strong>UHID:</strong></td>
                        <td>{{ $booking->patient->uhid ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Age / Sex:</strong></td>
                        <td>{{ $booking->patient->age ?? '-' }} Year(s) / {{ $booking->patient->gender ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Contact No:</strong></td>
                        <td>{{ $booking->patient->mobile ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Client Name:</strong></td>
                        <td>{{ $booking->client->client_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Collection Centre:</strong></td>
                        <td>{{ $booking->collectioncentre->centre_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Collection Boy:</strong></td>
                        <td>{{ ucfirst($booking->collectionboy->full_name ?? 'N/A') }}</td>
                    </tr>     
                    <tr>
                        <td><strong>Refer Doctor:</strong></td>
                        <td>{{ ucfirst($booking->doctor->name ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td>{{ $booking->patient->full_address ?? '-' }}{{ $booking->patient->city ? ', ' . $booking->patient->city : '' }}{{ $booking->patient->state ? ', ' . $booking->patient->state : '' }}{{ $booking->patient->pin_code ? ' - ' . $booking->patient->pin_code : '' }}</td>
                    </tr>
                </table>
            </td>

            <!-- Right: Bill Info -->
            <td style="width: 44%; padding-left: 10px;">
                @php
                    $formatter = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
                    $subTotalWords = $formatter->format($booking->sub_total);
                @endphp
                <table style="width: 100%;"> 
                    <tr>
                        <td style="width: 36%;"><strong>Bill No.:</strong></td>
                        <td>{{ $booking->billing_type === 'cash' ? 'PCS' : ($booking->billing_type === 'credit' ? 'PCR' : '') }}{{ $booking->order_id }}</td>
                    </tr>
                    <tr>
                        <td><strong>Bill Type:</strong></td>
                        <td>{{ ucfirst($booking->billing_type) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Bill Date:</strong></td>
                        <td>{{ \Carbon\Carbon::parse($booking->created_at)->setTimezone('Asia/Kolkata')->format('d/m/Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Print Date:</strong></td>
                        <td>{{ \Carbon\Carbon::now('Asia/Kolkata')->format('d/m/Y, h:i A') }}</td>
                    </tr>            
                </table>
            </td>
        </tr>
    </table>

    <!-- Services / Tests Table -->
    <div class="section-title">Test & Package Details</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">S.No</th>
                <th style="width: 44%;">Test / Package Name</th>
                <th style="width: 14%;">Code</th>
                <th style="width: 12%;">Type</th>
                <th style="width: 6%; text-align: center;">Qty</th>
                <th style="width: 9%; text-align: right;">MRP</th>
                <th style="width: 9%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($booking->bookingTests as $test)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>

                    @if ($test->type === 'test')
                        <td>{{ ucfirst(optional($test->test)->test_name ?? 'N/A') }}</td>
                        <td>{{ optional($test->test)->test_code ?? 'N/A' }}</td>
                    @elseif ($test->type === 'package')
                        <td>{{ ucfirst(optional($test->package)->package_name ?? 'N/A') }}</td>
                        <td>{{ optional($test->package)->package_code ?? 'N/A' }}</td>
                    @else
                        <td colspan="2">N/A</td>
                    @endif
                    <td>{{ ucfirst($test->type ?? 'N/A') }}</td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">₹{{ number_format($test->mrp, 2) }}</td>
                    <td style="text-align: right;">₹{{ number_format($test->final_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Box -->
    <table class="summary-table">
        <tr>
            <td style="text-align: left;"><strong>Gross Amount:</strong></td>
            <td style="text-align: right;">₹{{ number_format($booking->total_mrp, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Total Discount:</strong></td>
            <td style="text-align: right;">₹{{ number_format($booking->total_mrp - $booking->sub_total, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Grand Total:</strong></td>
            <td style="text-align: right;"><strong>₹{{ number_format($booking->sub_total, 2) }}</strong></td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Total Collected:</strong></td>
            <td style="text-align: right;">₹{{ number_format($booking->sub_total, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Due Amount:</strong></td>
            <td style="text-align: right;">₹0.00</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: left; font-size: 10px; padding-top: 4px; border-top: 1px dashed #ccc;">
                <strong>Amount in Words:</strong> {{ ucfirst($subTotalWords) }} only
            </td>
        </tr>
    </table>

    <!-- Client Details -->
    @if(!empty($booking->client))
    <div class="section-title">Client Details</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 35%;">Name</th>
                <th style="width: 45%;">Address</th>
                <th style="width: 20%;">GSTIN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ ucfirst($booking->client->client_name ?? 'N/A') }}</td>
                <td>{{ $booking->client->address ?? 'N/A' }}</td>       
                <td>{{ $booking->client->gst_no ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Prepared By -->
    <div class="section-title">Prepared By</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 33%;">Prepared By</th>
                <th style="width: 33%;">Cashier</th>
                <th style="width: 34%;">Manager</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ ucfirst($booking->createdBy->name ?? 'N/A') }}</td>
                <td>Cashier</td>       
                <td>Manager</td>
            </tr>
        </tbody>
    </table>

    <!-- Bill Remark -->
    @php
        $remark = $booking->payments->pluck('payment_remarks')->filter()->first();
    @endphp
    @if(!empty($remark))
    <div class="section-title">Bill Remark</div>
    <table class="bordered-table">
        <tbody>
            <tr>
                <td>{{ $remark }}</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Receipt Details -->
    @if($booking->payments->isNotEmpty())
    <div class="section-title">Receipt Details</div>
    <table class="bordered-table">
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">S.No</th>
                <th style="width: 30%;">Receipt Number</th>
                <th style="width: 25%;">Receipt Date</th>
                <th style="width: 17%; text-align: right;">Amount</th>
                <th style="width: 20%;">Payment Mode</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($booking->payments as $payment)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $payment->receipt_number }}</td>       
                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->setTimezone('Asia/Kolkata')->format('d/m/Y, h:i A') }}</td>
                    <td style="text-align: right;">₹{{ number_format($payment->amount, 2) }}</td>            
                    <td>{{ ucfirst($payment->payment_type ?? 'N/A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

</main>

<!-- Footer -->
<div class="footer-box">
    @if(!empty($printHeader?->footer_logo))
        <img src="{{ asset('storage/' . $printHeader->footer_logo) }}" style="max-height: 12mm; max-width: 100%; height: auto;">
    @else
        <div>Thank you for visiting {{ $printHeader->lab_name ?? 'PS PathLab' }}</div>
    @endif
</div>

</body>
</html>
