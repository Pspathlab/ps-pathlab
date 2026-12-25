<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Out Patient Bill</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 12mm 12mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.35;
            margin: 0;
            padding: 0;
            color: #000;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        h2 {
            text-align: center;
            background: #7B68EE;
            color: #fff;
            padding: 6px;
            margin: 0 0 8px 0;
            letter-spacing: 1px;
            font-size: 14px;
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
            padding: 4px 6px;
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        th {
            background: #E6E6FA;
            font-weight: bold;
            font-size: 11px;
        }
        .no-border td {
            border: none !important;
            padding: 2px 5px;
        }
        .section-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            padding: 4px;
        }
        .summary-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            padding: 5px;
            font-weight: bold;
            background: #fff;
            text-align: center;
            font-size: 11px;
        }
        .right-align { text-align: right; }
        h4 {
            background: #E6E6FA;
            padding: 3px 6px;
            margin: 8px 0 4px 0;
            font-size: 11px;
        }
        .bordered-table th, .bordered-table td {
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

@php
$printHeader = \App\Models\Ad::where('lab_id', $booking->lab_center_id)->first();
@endphp

@if(!empty($printHeader?->header_logo) && file_exists(public_path('storage/' . $printHeader->header_logo)))
    <div style="text-align:center; border-bottom:2px solid #000; padding-bottom:5px; margin-bottom: 8px;">
        <img src="{{ public_path('storage/' . $printHeader->header_logo) }}" style="max-height:25mm; max-width: 100%; height: auto;">
    </div>
@endif

<!-- Patient + Doctor Info (Table layout for 100% PDF engine compatibility) -->
<table style="width: 100%; border: none; margin-bottom: 8px;">
    <tr>
        <!-- Left Box -->
        <td style="width: 49%; padding: 0;">
            <div class="section-box">
                <table class="no-border" style="width: 100%;">
                    <tr><td style="width: 35%;"><strong>Name:</strong></td><td>{{ $booking->patient->title }} {{ $booking->patient->first_name }} {{ $booking->patient->last_name }}</td></tr>
                    <tr><td><strong>UHID:</strong></td><td>{{ $booking->patient->uhid ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Contact No:</strong></td><td>{{ $booking->patient->mobile ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Age/Sex:</strong></td><td>{{ $booking->patient->age ?? 'N/A' }} Year(s) / {{ $booking->patient->gender ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Print Date:</strong></td><td>{{ \Carbon\Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i A') }}</td></tr>
                    <tr><td><strong>Address:</strong></td><td>{{ $booking->patient->full_address ?? '-' }}{{ $booking->patient->city ? ', ' . $booking->patient->city : '' }}{{ $booking->patient->pin_code ? ' - ' . $booking->patient->pin_code : '' }}</td></tr>
                </table>
            </div>
        </td>

        <td style="width: 2%;"></td>

        <!-- Right Box -->
        <td style="width: 49%; padding: 0;">
            <div class="section-box">
                <table class="no-border" style="width: 100%;">
                    <tr><td style="width: 40%;"><strong>Ref Doctor:</strong></td><td>{{ ucfirst($booking->doctor->name ?? 'N/A') }}</td></tr>
                    <tr><td><strong>Client Name:</strong></td><td>{{ ucfirst($booking->client->client_name ?? 'N/A') }}</td></tr>
                    <tr><td><strong>Client Address:</strong></td><td>{{ $booking->client->address ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Client GST:</strong></td><td>{{ $booking->client->gst_no ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Collection Center:</strong></td><td>{{ $booking->collectioncentre->centre_name ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Collection Boy:</strong></td><td>{{ $booking->collectionboy->full_name ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Discount Scheme:</strong></td><td>{{ $booking->discount_note ?? 'N/A' }}</td></tr>   
                </table>
            </div>
        </td>
    </tr>
</table>

<!-- Summary Highlights -->
<table style="width: 100%; margin-top: 4px; margin-bottom: 8px;">
    <tr>
        <td style="width: 25%; padding: 0 3px 0 0;">
            <div class="summary-box">
                BILL NUMBER<br>{{ $booking->billing_type === 'cash' ? 'PCS' : ($booking->billing_type === 'credit' ? 'PCR' : '') }}{{ $booking->order_id }}
            </div>
        </td>
        <td style="width: 25%; padding: 0 3px;">
            <div class="summary-box">
                BILL TYPE<br>{{ ucfirst($booking->billing_type) }}
            </div>
        </td>
        <td style="width: 25%; padding: 0 3px;">
            <div class="summary-box">
                BILL DATE<br>{{ \Carbon\Carbon::parse($booking->created_at)->setTimezone('Asia/Kolkata')->format('d-m-Y H:i A') }}
            </div>
        </td>
        <td style="width: 25%; padding: 0 0 0 3px;">
            <div class="summary-box">
                BILL AMOUNT<br>₹{{ number_format($booking->sub_total, 2) }}
            </div>
        </td>
    </tr>
</table>

<!-- Services -->
<table class="bordered-table" style="text-align: center; margin-top: 6px;">
    <thead>
        <tr>
            <th style="width: 6%;">S.No</th>
            <th style="width: 44%; text-align: left;">Test / Package Name</th>
            <th style="width: 14%;">Code</th>
            <th style="width: 12%;">Type</th>
            <th style="width: 6%;">Qty</th>
            <th style="width: 9%; text-align: right;">MRP</th>
            <th style="width: 9%; text-align: right;">Total</th>
        </tr>
    </thead>
    <tbody>
         @foreach ($booking->bookingTests as $test)
            <tr>
                <td>{{ $loop->iteration }}</td>
                @if ($test->type === 'test')
                    <td style="text-align: left;">{{ ucfirst(optional($test->test)->test_name ?? 'N/A') }}</td>
                    <td>{{ optional($test->test)->test_code ?? 'N/A' }}</td>
                @elseif ($test->type === 'package')
                    <td style="text-align: left;">{{ ucfirst(optional($test->package)->package_name ?? 'N/A') }}</td>
                    <td>{{ optional($test->package)->package_code ?? 'N/A' }}</td>
                @else
                    <td colspan="2">N/A</td>
                @endif
                <td>{{ ucfirst($test->type ?? 'N/A') }}</td>
                <td>1</td>
                <td style="text-align: right;">{{ number_format($test->mrp, 2) }}</td>
                <td style="text-align: right;">{{ number_format($test->final_price, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Totals Table -->
<table style="width: 45%; margin-left: auto; margin-top: 6px;">
    <tr>
        <td style="text-align: left;"><strong>Gross Amount:</strong></td>
        <td style="text-align: right;">₹{{ number_format($booking->total_mrp, 2) }}</td>
    </tr>
    <tr>
        <td style="text-align: left;"><strong>Total Discount:</strong></td>
        <td style="text-align: right;">₹{{ number_format($booking->total_mrp - $booking->sub_total, 2) }}</td>
    </tr>
    <tr>
        <td style="text-align: left; border-top: 1px solid #000;"><strong>Grand Total:</strong></td>
        <td style="text-align: right; border-top: 1px solid #000;"><strong>₹{{ number_format($booking->sub_total, 2) }}</strong></td>
    </tr>
    <tr>
        <td style="text-align: left;"><strong>Total Collected:</strong></td>
        <td style="text-align: right;">₹{{ number_format($booking->sub_total, 2) }}</td>
    </tr>
    <tr>
        <td style="text-align: left;"><strong>Due Amount:</strong></td>
        <td style="text-align: right;">₹0.00</td>
    </tr>
</table>

@php
    $formatter = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
    $subTotalWords = $formatter->format($booking->sub_total);
@endphp
<p style="background: #E6E6FA; padding: 4px 6px; margin: 6px 0; font-size: 10px;">
    <strong>Rupees in Words:</strong> {{ ucfirst($subTotalWords) }} only
</p>

<!-- Prepared By -->
<h4>Prepared By</h4>
<table class="bordered-table" style="text-align: center;">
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

<!-- Remarks -->
@php
    $remarks = $booking->payments->pluck('payment_remarks')->filter()->toArray();
@endphp
@if(!empty($remarks))
<h4>Bill Remark</h4>
<table class="bordered-table">
    <tr>
        <td>
            @foreach ($remarks as $remark)
                {{ $remark }}<br>
            @endforeach
        </td>
    </tr>
</table>
@endif

<!-- Receipts -->
@if($booking->payments->isNotEmpty())
<h4>Receipt Details</h4>
<table class="bordered-table" style="text-align: center;">
    <thead>
        <tr>
            <th style="width: 8%;">Sr No.</th>
            <th style="width: 32%;">Receipt No.</th>
            <th style="width: 25%;">Receipt Date</th>
            <th style="width: 17%; text-align: right;">Amount</th>
            <th style="width: 18%;">Payment Mode</th>
        </tr>
    </thead>
    <tbody>
        @foreach($booking->payments as $index => $payment)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $payment->receipt_number }}</td>
            <td>{{ \Carbon\Carbon::parse($payment->created_at)->setTimezone('Asia/Kolkata')->format('d-m-Y H:i A') }}</td>
            <td style="text-align: right;">₹{{ number_format($payment->amount, 2) }}</td>           
            <td>{{ ucfirst($payment->payment_type ?? 'N/A') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<div style="text-align:center; border-top:1px solid #000; padding-top:4px; margin-top: 12px; font-size:10px;">
    @if(!empty($printHeader?->footer_logo) && file_exists(public_path('storage/' . $printHeader->footer_logo)))
       <img src="{{ public_path('storage/' . $printHeader->footer_logo) }}" style="max-height:12mm; max-width: 100%; height: auto;">
    @else
        <div>Thank you for visiting {{ $printHeader->lab_name ?? 'PS PathLab' }}</div>
    @endif
</div>

</body>
</html>
