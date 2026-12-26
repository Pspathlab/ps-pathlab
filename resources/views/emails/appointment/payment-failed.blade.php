<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Appointment Cancelled - Payment Failed</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient' }},</p>

    <p>Your appointment has been cancelled because we did not receive the payment within the 30-minute window.</p>

    <p><strong>Appointment ID:</strong> {{ $appointment->id }}</p>
    <p><strong>Total Amount:</strong> ₹{{ number_format((float) $appointment->total_price, 2) }}</p>

    <p>If you still wish to go ahead with this booking, please click the link below to book again:</p>
    <p><a href="{{ url('/lab-tests') }}" style="display:inline-block;padding:10px 18px;background:#c61a1a;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;">Book Appointment Again</a></p>

    <p>Thank you,<br>PS PATHLAB</p>
</body>
</html>
