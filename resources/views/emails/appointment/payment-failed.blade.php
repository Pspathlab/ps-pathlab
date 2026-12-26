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
    <title>Payment Failed</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ $patientName }},</p>

    <h3 style="color:#d9534f;">⚠️ Payment Failed</h3>

    <p>Unfortunately, your payment of ₹{{ number_format((float) $appointment->total_price, 2) }} could not be completed.</p>

    <p>Your appointment is not confirmed yet. However, your appointment request is still active, and you can retry the payment within the remaining validity period.</p>

    <h3 style="margin-bottom: 5px;">Appointment Details:</h3>
    <ul style="list-style: none; padding: 0; margin-top: 0;">
        <li>📋 <strong>Appointment ID:</strong> {{ $appointment->id }}</li>
        <li>🩺 <strong>Service/Test/Package:</strong> {{ $testNamesStr }}</li>
        <li>💳 <strong>Payment Status:</strong> FAILED</li>
        <li>📅 <strong>Appointment Date:</strong> {{ optional($appointment->created_at)->format('d M Y') }}</li>
        <li>⏰ <strong>Appointment Time:</strong> {{ optional($appointment->created_at)->format('h:i A') }}</li>
    </ul>

    <h3 style="margin-bottom: 5px;">Retry Payment</h3>
    <p>You can try the payment again using the link below:</p>
    <p>💳 Pay Now: <a href="{{ $appointment->payment_link }}" style="color:#2957a4;text-decoration:underline;">{{ $appointment->payment_link }}</a></p>

    <p>⏳ <strong>Payment Link Validity:</strong><br>
    The payment link is valid for 30 minutes from the time your appointment request was created. The link will remain active only for the remaining validity period.</p>

    <p>For any assistance, please contact us:<br>
    📞 +91-9667492046</p>

    <p>Team PS PATHLAB<br>
    Health to Happiness</p>
</body>
</html>
