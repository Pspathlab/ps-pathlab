<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Complete your appointment payment</title>
</head>
<body style="font-family:Arial, sans-serif; color:#333; line-height:1.6;">
    <p>Dear {{ trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient' }},</p>

    <p>Your appointment is ready. Please complete the payment using the secure payment link below.</p>

    <p><strong>Appointment ID:</strong> {{ $appointment->id }}</p>
    <p><strong>Amount:</strong> ₹{{ number_format((float) $appointment->total_price, 2) }}</p>
    <p><strong>Valid until:</strong> {{ optional($appointment->payment_link_expires_at)->format('d M Y h:i A') }}</p>

    <p>
        <a href="{{ $appointment->payment_link }}" style="display:inline-block;padding:12px 20px;background:#2957a4;color:#ffffff;text-decoration:none;border-radius:6px;">
            Pay Now
        </a>
    </p>

    <p>This payment link will expire after 30 minutes. If it expires, the appointment will be marked as failed and you will need to contact the lab.</p>

    <p>Thank you,<br>PS PATHLAB</p>
</body>
</html>
