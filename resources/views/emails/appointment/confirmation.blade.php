<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PS PATHLAB Appointment Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; margin: 0;">
    <div style="max-width: 600px; background: #ffffff; margin: 0 auto; padding: 30px; border-radius: 10px; border-top: 5px solid #2957a4; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <div style="text-align: center; margin-bottom: 25px;">
            <h2 style="color: #2957a4; margin: 0; font-size: 24px;">PS PATHLAB</h2>
            <p style="color: #777; margin: 5px 0 0 0; font-style: italic;">Health to Happiness</p>
        </div>

        @php
            $patientName = trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient';
        @endphp
        
        <p style="font-size: 16px; color: #333;">Dear <strong>{{ $patientName }}</strong>,</p>

        @if($appointment->payment_status === 'pending' && $appointment->payment_method !== 'pay_on_arrival' && $appointment->payment_method !== 'pay_later')
            <!-- STATE: Pending Online Payment -->
            <h3 style="color: #dc3545; margin-bottom: 10px; font-size: 18px;">⚠️ Action Required – Complete Payment to Confirm Your Appointment</h3>
            <p style="margin-top: 0; color: #555; line-height: 1.5;">Thank you for choosing PS PATHLAB.</p>
            <p style="color: #555; line-height: 1.5;">Your appointment request has been created successfully. However, <strong>your appointment is not yet confirmed.</strong></p>
            <p style="color: #555; line-height: 1.5;">To confirm your appointment, please complete your payment using the secure payment link below:</p>
            
            @if($appointment->payment_link)
                <div style="text-align: center; margin: 25px 0;">
                    <a href="{{ $appointment->payment_link }}" style="display: inline-block; padding: 14px 28px; background: #28a745; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 16px;">💳 Pay Now</a>
                </div>
            @endif
        @else
            <!-- STATE: Confirmed (Paid or Pay on Arrival) -->
            <h3 style="color: #28a745; margin-bottom: 10px; font-size: 18px;">✅ Appointment Confirmed</h3>
            
            @if($appointment->payment_method === 'pay_on_arrival' || $appointment->payment_method === 'pay_later')
                <p style="margin-top: 0; color: #555; line-height: 1.5;">Your appointment has been successfully confirmed with <strong>Pay on Arrival</strong> as the payment method.</p>
            @elseif($appointment->payment_status === 'paid')
                <p style="margin-top: 0; color: #555; line-height: 1.5;">Your appointment has been successfully confirmed and your online payment has been received.</p>
            @else
                <p style="margin-top: 0; color: #555; line-height: 1.5;">Your appointment has been successfully confirmed.</p>
            @endif
        @endif

        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; margin: 25px 0; border: 1px solid #e2e8f0; font-size: 15px; color: #444;">
            <p style="margin: 0 0 15px 0; font-size: 16px; color: #2957a4; font-weight: bold;">Appointment Details</p>
            <p style="margin: 10px 0;">📋 <strong>Appointment ID:</strong> {{ $appointment->appointment_id ?? $appointment->id ?? 'N/A' }}</p>
            <p style="margin: 10px 0;">👤 <strong>Patient Name:</strong> {{ $patientName }}</p>
            
            @php
                $testNames = $appointment->items && $appointment->items->isNotEmpty() ? $appointment->items->map(function($item) {
                    return $item->test_name ?? $item->package_name ?? 'N/A';
                })->implode(', ') : 'N/A';
            @endphp
            <p style="margin: 10px 0;">🧪 <strong>Test/Package:</strong> {{ $testNames }}</p>
            
            @php
                $firstItem = $appointment->items ? $appointment->items->first() : null;
                $date = $firstItem && $firstItem->preferred_date ? $firstItem->preferred_date->format('d M Y') : 'N/A';
                $time = $firstItem && $firstItem->preferred_time ? \Carbon\Carbon::parse($firstItem->preferred_time)->format('h:i A') : 'N/A';
            @endphp
            @if($appointment->payment_status === 'pending' && $appointment->payment_method !== 'pay_on_arrival' && $appointment->payment_method !== 'pay_later')
                <p style="margin: 10px 0;">💰 <strong>Amount Payable:</strong> ₹{{ number_format($appointment->total_amount ?? 0, 2) }}</p>
            @elseif($appointment->payment_status === 'paid')
                <p style="margin: 10px 0;">📅 <strong>Date:</strong> {{ $date }}</p>
                <p style="margin: 10px 0;">⏰ <strong>Time:</strong> {{ $time }}</p>
                <p style="margin: 10px 0;">💰 <strong>Amount Paid:</strong> ₹{{ number_format($appointment->total_amount ?? 0, 2) }}</p>
                <p style="margin: 10px 0;">💳 <strong>Payment Status:</strong> PAID</p>
                <p style="margin: 10px 0;">🧾 <strong>Transaction ID:</strong> {{ $appointment->transaction_id ?? $appointment->razorpay_payment_id ?? 'N/A' }}</p>
            @else
                <p style="margin: 10px 0;">📅 <strong>Date:</strong> {{ $date }}</p>
                <p style="margin: 10px 0;">⏰ <strong>Time:</strong> {{ $time }}</p>
                <p style="margin: 10px 0;">💰 <strong>Amount:</strong> ₹{{ number_format($appointment->total_amount ?? 0, 2) }}</p>
                @if($appointment->payment_method === 'pay_on_arrival' || $appointment->payment_method === 'pay_later')
                    <p style="margin: 10px 0;">💳 <strong>Payment Status:</strong> Pending – Pay on Arrival</p>
                @else
                    <p style="margin: 10px 0;">💳 <strong>Payment Status:</strong> {{ ucfirst(str_replace('_', ' ', $appointment->payment_status ?? 'N/A')) }}</p>
                @endif
            @endif
        </div>

        @if($appointment->payment_status === 'pending' && $appointment->payment_method !== 'pay_on_arrival' && $appointment->payment_method !== 'pay_later')
            <div style="background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; border-radius: 4px; margin-bottom: 20px;">
                <p style="margin: 0 0 10px 0; color: #856404; font-size: 14px;"><strong>⏳ Please Note:</strong> This payment link is valid for 30 minutes only. Your appointment will be confirmed automatically after successful payment.</p>
                <p style="margin: 0; color: #856404; font-size: 14px;">If the payment is not completed within the validity period, the payment link will expire and your appointment request may be cancelled.</p>
            </div>
        @elseif($appointment->payment_method === 'pay_on_arrival' || $appointment->payment_method === 'pay_later')
            <p style="color: #d9534f; font-weight: bold; font-size: 15px;">Please make the payment at the time of your visit.</p>
        @elseif($appointment->payment_status === 'paid')
            <p style="color: #28a745; font-weight: bold; font-size: 15px;">Your payment has been successfully processed, and your appointment is now confirmed.</p>
        @endif

        <p style="color: #333; font-size: 15px;">Thank you for choosing <strong>PS PATHLAB</strong>.</p>

        <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
            <p style="margin: 0 0 5px 0; color: #666; font-size: 14px;">For any assistance, please contact us:</p>
            <p style="margin: 0; font-weight: bold; color: #2957a4; font-size: 15px;">📞 +91-9667492046</p>
            <p style="margin: 5px 0 15px 0; font-weight: bold; color: #2957a4; font-size: 15px;">📧 info@pspathlab.com</p>
            <p style="margin: 0; color: #333;">Regards,</p>
            <p style="margin: 5px 0 0 0; color: #333; font-weight: bold;">Team PS PATHLAB</p>
        </div>
        
    </div>
</body>
</html>