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
    <title>Appointment Cancelled - Payment Window Expired</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ $patientName }},</p>

    <p>Your payment link for appointment <strong>{{ $appointment->id }}</strong> has expired because the payment was not completed within the 30-minute validity period.</p>

    <p>As the payment was not received within the specified time, your appointment request has been automatically cancelled.</p>

    <h3 style="margin-bottom: 5px;">Appointment Details:</h3>
    <ul style="list-style: none; padding: 0; margin-top: 0;">
        <li><strong>Appointment ID:</strong> {{ $appointment->id }}</li>
        <li><strong>Patient Name:</strong> {{ $patientName }}</li>
        <li><strong>Test/Package:</strong> {{ $testNamesStr }}</li>
        <li><strong>Appointment Date:</strong> {{ optional($appointment->created_at)->format('d M Y') }}</li>
        <li><strong>Appointment Time:</strong> {{ optional($appointment->created_at)->format('h:i A') }}</li>
        <li><strong>Payment Status:</strong> EXPIRED</li>
        <li><strong>Appointment Status:</strong> CANCELLED</li>
        <li><strong>Cancellation Reason:</strong> Payment not received within 30 minutes</li>
    </ul>

    <p>To book the test/package again, please create a new appointment through our booking platform.</p>

    <p>If you need any assistance, please contact us:<br>
    📞 +91-9667492046</p>

    <p>Regards,<br>
    Team PS PATHLAB<br>
    Health to Happiness</p>
</body>
</html>
