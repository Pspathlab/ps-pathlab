<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Appointment Invoice</title>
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
        .bordered-table th, .bordered-table td {
            border: 1px solid #ddd;
        }
        .no-border td {
            border: none !important;
            padding: 3px 5px;
        }
        .section-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            padding: 4px;
            margin-bottom: 6px;
        }
        .summary-box {
            border: 1px solid #7B68EE;
            border-radius: 4px;
            padding: 5px;
            font-weight: bold;
            text-align: center;
            background: #fff;
            font-size: 11px;
        }
        .right-align {
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $invoiceNumber = $appointment->receipt_number ?: ($appointment->order_id ?: 'APT-'.$appointment->id);
        $invoiceDate = $appointment->created_at
            ? $appointment->created_at->setTimezone('Asia/Kolkata')->format('d-m-Y H:i A')
            : \Carbon\Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i A');
        $discount = (float) ($appointment->discount ?? 0);
        $grandTotal = (float) ($appointment->total_price ?? 0);
        $grossAmount = $grandTotal + $discount;
    @endphp

    <h2>APPOINTMENT INVOICE</h2>

    <div class="section-box">
        <table class="no-border" style="width: 100%;">
            <tr>
                <td style="width: 50%;"><strong>Name:</strong> {{ trim(($patient->title ?? '').' '.($patient->first_name ?? '').' '.($patient->last_name ?? '')) ?: 'N/A' }}</td>
                <td style="width: 50%;"><strong>UHID:</strong> {{ $patient->uhid ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Contact No:</strong> {{ $patient->mobile ?? 'N/A' }}</td>
                <td><strong>Email:</strong> {{ $patient->email ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Age / Sex:</strong> {{ $patient->age ?? 'N/A' }} Year(s) / {{ $patient->gender ?? 'N/A' }}</td>
                <td><strong>Invoice Date:</strong> {{ $invoiceDate }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Patient Address:</strong> {{ $appointment->patient_address ?: ($patient->full_address ?? 'N/A') }}</td>
            </tr>
        </table>
    </div>

    <!-- Summary Highlights -->
    <table style="width: 100%; margin-top: 4px; margin-bottom: 6px;">
        <tr>
            <td style="width: 25%; padding: 0 3px 0 0;">
                <div class="summary-box">
                    INVOICE NO.<br>{{ $invoiceNumber }}
                </div>
            </td>
            <td style="width: 25%; padding: 0 3px;">
                <div class="summary-box">
                    ORDER ID<br>{{ $appointment->order_id ?? $appointment->id }}
                </div>
            </td>
            <td style="width: 25%; padding: 0 3px;">
                <div class="summary-box">
                    TYPE<br>{{ ucwords(str_replace('_', ' ', $appointment->appointment_type ?? 'N/A')) }}
                </div>
            </td>
            <td style="width: 25%; padding: 0 0 0 3px;">
                <div class="summary-box">
                    AMOUNT<br>₹{{ number_format($grandTotal, 2) }}
                </div>
            </td>
        </tr>
    </table>

    <div class="section-box">
        <table class="no-border" style="width: 100%;">
            <tr>
                <td style="width: 50%;"><strong>Lab:</strong> {{ $appointment->lab?->name ?? 'N/A' }}</td>
                <td style="width: 50%;"><strong>Location:</strong> {{ ucfirst($appointment->location ?? 'N/A') }}</td>
            </tr>
            <tr>
                <td><strong>Payment Method:</strong> {{ ucwords(str_replace('_', ' ', $appointment->payment_method ?? 'N/A')) }}</td>
                <td><strong>Payment Status:</strong> {{ ucfirst($appointment->payment_status ?? 'N/A') }}</td>
            </tr>
            <tr>
                <td><strong>Appointment Status:</strong> {{ ucfirst($appointment->appointment_status ?? 'N/A') }}</td>
                <td><strong>Transaction ID:</strong> {{ $appointment->transaction_id ?? 'N/A' }}</td>
            </tr>
            @if(!empty($appointment->special_instructions))
            <tr>
                <td colspan="2"><strong>Special Instructions:</strong> {{ $appointment->special_instructions }}</td>
            </tr>
            @endif
        </table>
    </div>

    <table class="bordered-table" style="margin-top: 6px;">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">S.No</th>
                <th style="width: 38%;">Test / Package Name</th>
                <th style="width: 12%;">Type</th>
                <th style="width: 15%;">Preferred Date</th>
                <th style="width: 13%;">Preferred Time</th>
                <th style="width: 16%; text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointment->items as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ ucfirst($item->item_type ?? 'N/A') }}</td>
                    <td>{{ optional($item->preferred_date)->format('d-m-Y') ?? 'N/A' }}</td>
                    <td>{{ $item->preferred_time ?? 'N/A' }}</td>
                    <td class="right-align">₹{{ number_format((float) $item->price, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No appointment items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table style="width: 45%; margin-left: auto; margin-top: 6px;">
        <tr>
            <td style="text-align: left;"><strong>Gross Amount:</strong></td>
            <td style="text-align: right;">₹{{ number_format($grossAmount, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Total Discount:</strong></td>
            <td style="text-align: right;">₹{{ number_format($discount, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: left; border-top: 1px solid #000;"><strong>Grand Total:</strong></td>
            <td style="text-align: right; border-top: 1px solid #000;"><strong>₹{{ number_format($grandTotal, 2) }}</strong></td>
        </tr>
        <tr>
            <td style="text-align: left;"><strong>Amount {{ $appointment->payment_status === 'paid' ? 'Paid' : 'Payable' }}:</strong></td>
            <td style="text-align: right;"><strong>₹{{ number_format($grandTotal, 2) }}</strong></td>
        </tr>
    </table>
</body>
</html>
