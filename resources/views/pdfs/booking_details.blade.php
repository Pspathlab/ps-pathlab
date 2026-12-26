<!DOCTYPE html>
<html>
<head>
    <title>Out Patient Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 15px;
            color: #000;
        }
        h2 {
            text-align: center;
            background: #7B68EE;
            color: #fff;
            padding: 6px;
            margin: 0 0 8px 0;
            letter-spacing: 1px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        th, td {
            padding: 5px 8px;
            border: none;
        }
        th {
            background: #E6E6FA;
            font-weight: bold;
            
        }
        .no-border td {
            border: none !important;
            padding: 3px 5px;
        }
        .section-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            margin-bottom: 5px; 
        }
        .summary-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            padding: 6px;
            font-weight: bold;
            background: #fff;
        }
        .double-row td {
            border-top: none;
            border-bottom: none;
        }
        .right-align { text-align: right; }
        h4 {
            background: #E6E6FA;
            padding: 4px;
            margin-top: 10px;
        }
        .footer-note {
            font-size: 11px;
            margin-top: 8px;
            color: #333;
        }
    </style>
</head>
<body>

@php
$printHeader = \App\Models\Ad::where('lab_id', $booking->lab_center_id)->first();
@endphp
<div style="text-align:center; border-bottom:2px solid #000; padding-bottom:5px;">
        @if(!empty($printHeader?->header_logo))
            <img src="{{ public_path('storage/' . $printHeader->header_logo) }}" style="max-height:35mm; width: 100%; height: auto;">
        @endif  
    </div>
<!-- Patient + Doctor Info -->
<div style="display: flex; justify-content: space-between; gap: 4%; margin-bottom: 10px;">
    <div style="width:48%; float: left; align-items: stretch;" class="section-box">
        <table class="no-border">
            <tr><td><strong>Name:</strong> {{ $booking->patient->title }} {{ $booking->patient->first_name }} {{ $booking->patient->last_name }}</td></tr>
            <tr><td><strong>UHID:</strong> {{ $booking->patient->uhid ?? 'N/A' }}</td></tr>
            <tr><td><strong>Contact No.:</strong> {{ $booking->patient->mobile ?? 'N/A' }}</td></tr>
            <tr><td><strong>Age/Sex:</strong> {{ $booking->patient->age ?? 'N/A' }} Year(s)/{{ $booking->patient->gender ?? 'N/A' }}</td></tr>
           <!--  <tr><td><strong>Bill Date:</strong> {{ \Carbon\Carbon::parse($booking->created_at)->setTimezone('Asia/Kolkata')->format('d-m-y H:i A') }}</td></tr> -->
            <tr><td><strong>Print Date:</strong> {{ \Carbon\Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-y H:i A') }}</td></tr>
            <tr><td><strong>Patient Address:</strong> {{ $booking->patient->full_address ?? '-' }}, {{ $booking->patient->city ?? '-' }}, {{ $booking->patient->state ?? '-' }}, {{ $booking->patient->country ?? '-' }}, {{ $booking->patient->pin_code ?? '-' }}</td></tr>
        </table>
    </div>

    <div style="width:48%; float: right;" class="section-box">
        <table class="no-border">
            <tr><td><strong>Ref Doctor:</strong> {{ ucfirst($booking->doctor->name ?? 'N/A') }}</td></tr>
            <tr><td><strong>Client Name:</strong> {{ ucfirst($booking->client->client_name ?? 'N/A') }}</td></tr>
            <tr><td><strong>Client Address:</strong> {{ $booking->client->address ?? 'N/A' }}</td></tr>
            <tr><td><strong>Client GST:</strong> {{ $booking->client->gst_no ?? 'N/A' }}</td></tr>
            <tr><td><strong>Collection Center:</strong> {{ $booking->collectioncentre->centre_name ?? 'N/A' }}</td></tr>
            <tr><td><strong>Collection Boy:</strong> {{ $booking->collectionboy->full_name ?? 'N/A' }}</td>
            </tr>
            <tr><td><strong>Discount Scheme:</strong> {{ $booking->discount_note ?? 'NA' }}</td></tr>   
        </table>
    </div>

</div>
  <!-- Clearfix before Summary Boxes -->
<div style="clear: both;"></div>
<!-- Summary Boxes -->
<!-- Summary Boxes (Table layout for PDF compatibility) -->
<table style="width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 8px;">
    <tr>
        <td class="summary-box" style="width: 24%; text-align: center;">
            BILL NUMBER<br> {{ $booking->billing_type === 'cash' ? 'PCS' : ($booking->billing_type === 'credit' ? 'PCR' : '') }}{{ $booking->order_id }}</td>
        </td>
        <td class="summary-box" style="width: 24%; text-align: center;">
            BILL TYPE<br>{{ ucfirst($booking->billing_type) }}
        </td>
        <td class="summary-box" style="width: 24%; text-align: center;">
            BILL DATE<br>{{ \Carbon\Carbon::parse($booking->created_at)->setTimezone('Asia/Kolkata')->format('d-m-y H:i A') }}
        </td>
        <td class="summary-box" style="width: 24%; text-align: center;">
            BILL AMOUNT<br>{{ number_format($booking->sub_total, 2) }}
        </td>
    </tr>
</table>



<!-- Services -->
<table style="text-align: center;">
    <thead>
        <tr>
            <th>S.No</th>
            <th>Test/Package Name</th>
            <th>Code</th>
            <th>Type</th>
            <th>Qty</th>
            <th>MRP</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody class="no-border">
         @foreach ($booking->bookingTests as $test)
            <tr>
                <td>{{ $loop->iteration }}</td>

                @if ($test->type === 'test')
                    <td>{{ ucfirst(optional($test->test)->test_name ?? 'N/A') }}</td>
                    <td>{{ optional($test->test)->test_code ?? 'N/A' }}</td>
                @elseif ($test->type === 'package')
                    <td>{{ ucfirst(optional($test->package)->package_name ?? 'N/A') }}</td>
                    <td>{{ optional($test->package)->package_code ?? 'N/A' }}</td>
                @else
                    <td colspan="2">N/A</td>
                @endif
                <td>{{ ucfirst($test->type) ?? 'N/A' }}</td>
                <td>1</td>
                <td>{{ number_format($test->mrp, 2) }}</td>
                <td>{{ number_format($test->final_price, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<table class="right-align">
        <th></th>
            <tr>
                <td><strong>Gross Amount:</strong> {{ $booking->total_mrp }}</td>
            </tr>
            <tr>
                <td><strong>Total Discount:</strong> {{ $booking->total_mrp - $booking->sub_total }}</td>
            </tr>
            <tr>
                <td><strong>Grand Total:</strong> {{ $booking->sub_total }}</td>
            </tr>
            <tr>
                <td><strong>Total Collected:</strong> {{ $booking->sub_total }}</td>
            </tr>
            <tr>
                <td><strong>Due Amount:</strong> </td>
            </tr>
    </table>
        @php
            $formatter = new \NumberFormatter('en_IN', \NumberFormatter::SPELLOUT);
            $subTotalWords = $formatter->format($booking->sub_total);
        @endphp
<p style="background: #E6E6FA;"><strong>Rupees in Words:</strong> {{ ucfirst($subTotalWords) }} only</p>

<!-- Prepared By -->
<h4>Prepared By</h4>
<table class="no-border Prepared By">
    <tr>
        <td>{{ ucfirst($booking->createdBy->name) ?? 'N/A' }}</td>
        <td>Cashier</td>       
        <td>Manager</td>
        </tr>
</table>

<!-- Remarks -->
<h4>Bill Remark</h4>
<table class="no-border">
    <tr>
        <td>
            @php
                $remarks = $booking->payments->pluck('payment_remarks')->filter()->toArray();
            @endphp
            @forelse ($remarks as $remark)
                {{ $remark }}<br>
            @empty
                N/A
            @endforelse
        </td>
    </tr>
</table>


<table class="no-border">
    <h4>Receipt Details</h4>
    <thead>
        <tr>
            <th>Sr No.</th>
            <th>Receipt No.</th>
            <th>Receipt Date</th>
            <th>Amount</th>
            <th>Payment Mode</th>
        </tr>
    </thead>
    <tbody style="text-align: center;">
        @foreach($booking->payments as $index => $payment)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $payment->receipt_number }}</td>
            <td>{{ \Carbon\Carbon::parse($payment->created_at)->setTimezone('Asia/Kolkata')->format('d-m-y H:i A') }}</td>
            <td>{{ number_format($payment->amount,2) }}</td>           
            <td>{{ ucfirst($payment->payment_type ?? 'N/A') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div style="text-align:center; border-top:2px solid #000; padding-top:5px; font-size:12px;">
        @if(!empty($printHeader?->footer_logo))
           <img src="{{ public_path('storage/' . $printHeader->footer_logo) }}" style="max-height:15mm; width: 100%; height: auto;">
        @else
            <div>Thank you for visiting {{ $printHeader->lab_name ?? 'our lab' }}</div>
        @endif
    </div>
</body>
</html>
