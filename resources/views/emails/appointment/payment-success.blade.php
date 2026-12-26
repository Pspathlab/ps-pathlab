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
    <title>Payment Received & Appointment Confirmed</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ $patientName }},</p>

    <h3 style="color:#2957a4;">🎉 Payment Received & Appointment Confirmed</h3>

    <p>We are pleased to inform you that your payment of ₹{{ number_format((float) $appointment->total_price, 2) }} has been received successfully, and your appointment has now been confirmed.</p>
    
    <h3 style="margin-bottom: 5px;">Appointment Details:</h3>
    <ul style="list-style: none; padding: 0; margin-top: 0;">
        <li><strong>Appointment ID:</strong> {{ $appointment->id }}</li>
        <li><strong>Patient Name:</strong> {{ $patientName }}</li>
        <li><strong>Test/Package:</strong> {{ $testNamesStr }}</li>
        <li><strong>Appointment Date:</strong> {{ optional($appointment->created_at)->format('d M Y') }}</li>
        <li><strong>Appointment Time:</strong> {{ optional($appointment->created_at)->format('h:i A') }}</li>
        <li><strong>Payment Status:</strong> Paid</li>
        <li><strong>Payment Method:</strong> Online</li>
        <li><strong>Payment Date & Time:</strong> {{ now()->format('d M Y h:i A') }}</li>
        <li><strong>Transaction ID:</strong> {{ $appointment->transaction_id ?? 'N/A' }}</li>
        <li><strong>Amount Paid:</strong> ₹{{ number_format((float) $appointment->total_price, 2) }}</li>
    </ul>

    <p>Thank you for choosing PS PATHLAB for your healthcare needs.</p>

    <p>For any assistance or queries, please contact us:<br>
    📞 +91-9667492046</p>

    <p>Warm Regards,<br>
    Team PS PATHLAB<br>
    Health to Happiness</p>
</body>
</html>
