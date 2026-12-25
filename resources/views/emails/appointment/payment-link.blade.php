@php
    $patientName = trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient';
    $testNames = [];
    foreach($appointment->items as $item) {
        if ($item->package) {
            $testNames[] = $item->package->package_name;
        } elseif ($item->labTestMapping && $item->labTestMapping->test) {
            $testNames[] = $item->labTestMapping->test->test_name;
        } elseif ($item->directTest) {
            $testNames[] = $item->directTest->test_name;
        }
    }
    $testNamesStr = implode(', ', $testNames);
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Complete Payment to Confirm Your Appointment</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ $patientName }},</p>

    <p>Thank you for choosing PS PATHLAB.</p>

    <p>Your appointment request has been created successfully. However, your appointment is not yet confirmed.</p>
    
    <p>To confirm your appointment, please complete your payment using the secure payment link below:</p>

    <p>
        💳 Pay Now: <a href="{{ $appointment->payment_link }}" style="color:#2957a4;text-decoration:underline;">{{ $appointment->payment_link }}</a>
    </p>

    <h3 style="margin-bottom: 5px;">Appointment Details</h3>
    <ul style="list-style: none; padding: 0; margin-top: 0;">
        <li><strong>Appointment ID:</strong> {{ $appointment->id }}</li>
        <li><strong>Patient Name:</strong> {{ $patientName }}</li>
        <li><strong>Test/Package:</strong> {{ $testNamesStr }}</li>
        <li><strong>Amount Payable:</strong> ₹{{ number_format((float) $appointment->total_price, 2) }}</li>
    </ul>

    <p>⏳ <strong>Please Note:</strong> This payment link is valid for 30 minutes only. Your appointment will be confirmed automatically after successful payment.</p>

    <p>If the payment is not completed within the validity period, the payment link will expire and your appointment request may be cancelled.</p>

    <p>For any assistance, please contact us:<br>
    📞 +91-9667492046<br>
    📧 <a href="mailto:info@pspathlab.com" style="color:#2957a4;">info@pspathlab.com</a></p>

    <p>Thank you for choosing PS PATHLAB.<br>
    Team PS PATHLAB<br>
    Health to Happiness</p>
</body>
</html>
