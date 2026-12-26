<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <!-- Font Awesome (May not work in Gmail/Outlook, fallback text is safe) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>PS PATHLAB Appointment Confirmation</title>
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f6f9">
        <tr>
            <td align="center" style="padding:30px 15px;">
                <table width="650" cellpadding="0" cellspacing="0" border="0"
                    style="background:#ffffff;border-radius:10px;overflow:hidden;">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background:#2957a4;padding:30px;">
                            <h1 style="margin:0;color:#ffffff;font-size:28px;">
                                PS PATHLAB
                            </h1>
                            <p style="margin-top:10px;color:#d7e5ff;">
                                Health to Happiness
                            </p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding:35px;">
                            <p style="font-size:16px;color:#333333;">
                                Dear 
                                <strong>
                                    {{ trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient' }}
                                </strong>,
                            </p>
                            <p style="font-size:15px;color:#555;line-height:1.5;">
                                Thank you for choosing <strong style="color:#2957a4;">PS PATHLAB</strong>.
                                Your appointment has been confirmed. Please find your booking details below:
                            </p>
                            <table width="100%" cellpadding="12" cellspacing="0" border="0"
                                style="margin-top:20px;border:1px solid #d9e4f7;">
                                <tr>
                                    <td colspan="2" style="background:#2957a4;color:#ffffff;font-size:16px;font-weight:bold;">
                                        Appointment Details
                                    </td>
                                </tr>

                                <tr>
                                    <td width="40%" style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-user" style="margin-right:8px;color:#2957a4;"></i>Patient Name
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ trim(($appointment->patient->title ?? '') . ' ' . ($appointment->patient->first_name ?? '') . ' ' . ($appointment->patient->last_name ?? '')) ?: 'Patient' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-id-card" style="margin-right:8px;color:#2957a4;"></i>UHID Number
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ $appointment->patient->uhid ?? 'Not Assigned' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-stethoscope" style="margin-right:8px;color:#2957a4;"></i>Appointment Type
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ ucwords(str_replace('_', ' ', $appointment->appointment_type ?? 'N/A')) }}
                                    </td>
                                </tr>
                                @php
                                    $visitTypes = $appointment->items ? $appointment->items->pluck('visit_type')->filter()->unique()->map(fn($t) => ucfirst($t))->implode(', ') : null;
                                @endphp
                                @if($visitTypes)
                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-truck-medical" style="margin-right:8px;color:#2957a4;"></i>Visit Type
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ $visitTypes }}
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-location-dot" style="margin-right:8px;color:#2957a4;"></i>Location
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ $appointment->location ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-calendar-check" style="margin-right:8px;color:#2957a4;"></i>Appointment Status
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ ucfirst($appointment->appointment_status ?? 'confirmed') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-credit-card" style="margin-right:8px;color:#2957a4;"></i>Payment Status
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ ucfirst($appointment->payment_status ?? 'pending') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-wallet" style="margin-right:8px;color:#2957a4;"></i>Payment Mode
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        @php
                                            $method = $appointment->payment_method ?? 'N/A';
                                            $methodLabel = match($method) {
                                                'pay_now' => 'Pay Now (Online)',
                                                'pay_later' => 'Pay Later',
                                                'pay_on_arrival' => 'Pay on Arrival (Cash)',
                                                'both' => 'Both (Pay Now / Pay Later)',
                                                default => ucwords(str_replace('_', ' ', $method))
                                            };
                                        @endphp
                                        {{ $methodLabel }}
                                    </td>
                                </tr>

                                @if($appointment->patient_address)
                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-house" style="margin-right:8px;color:#2957a4;"></i>Address & Pin Code
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ $appointment->patient_address }}
                                    </td>
                                </tr>
                                @elseif($appointment->patient && ($appointment->patient->full_address || $appointment->patient->pin_code))
                                <tr>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#333; font-weight:bold;">
                                        <i class="fa fa-house" style="margin-right:8px;color:#2957a4;"></i>Address & Pin Code
                                    </td>
                                    <td style="border-bottom:1px solid #d9e4f7; color:#555;">
                                        {{ implode(', ', array_filter([$appointment->patient->full_address, $appointment->patient->city, $appointment->patient->pin_code])) }}
                                    </td>
                                </tr>
                                @endif

                                <tr>
                                    <td style="color:#333; font-weight:bold;">
                                        <i class="fa fa-clock" style="margin-right:8px;color:#2957a4;"></i>Appointment Time
                                    </td>
                                    <td style="color:#2957a4; font-weight:bold;">
                                        @php $items = $appointment->items ?? collect(); @endphp
                                        @if($items->isNotEmpty())
                                            @foreach($items as $item)
                                                <div style="margin-bottom:6px;">
                                                    {{ $item->preferred_date?->format('d M Y') ?? '-' }}
                                                    @if($item->preferred_time)
                                                        at {{ \Carbon\Carbon::parse($item->preferred_time)->format('h:i A') }}
                                                    @endif
                                                    @if($item->visit_type)
                                                        · {{ ucfirst($item->visit_type) }}
                                                    @endif
                                                </div>
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            @if($appointment->payment_status === 'pending')
                                <table width="100%" cellpadding="15" cellspacing="0" border="0" style="margin-top:20px;background:#fff3cd;border:1px solid #ffeeba;border-radius:6px;text-align:center;">
                                    <tr>
                                        <td>
                                            <p style="margin:0 0 10px 0;color:#856404;font-size:16px;font-weight:bold;">
                                                <i class="fa fa-circle-info" style="margin-right:8px;"></i>Payment Options
                                            </p>
                                            <p style="margin:0 0 15px 0;color:#856404;font-size:14px;line-height:1.4;">
                                                You have opted to pay later. You can pay on arrival at the lab, or you can pay online now using the secure link below:
                                            </p>
                                            @if($appointment->payment_link)
                                                <a href="{{ $appointment->payment_link }}" style="display:inline-block;padding:12px 24px;background:#28a745;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;">
                                                    Pay Online Now
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="margin-top:25px;color:#555;line-height:1.5;">
                                If you need any assistance regarding your appointment or services, please feel free to contact us.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#2957a4;color:#ffffff;padding:30px;text-align:center;font-family:Arial,Helvetica,sans-serif;">
                            <h3 style="margin:0 0 15px 0;color:#ffffff;font-size:22px;">
                                PS PATHLAB
                            </h3>

                            <p style="margin:8px 0;color:#ffffff;">
                                <i class="fa fa-location-dot" style="margin-right:8px;"></i>
                                198, Deepali Enclave, Pitampura, Delhi – 110034
                            </p>

                            <p style="margin:8px 0;color:#ffffff;">
                                <i class="fa fa-phone" style="margin-right:8px;"></i>
                                <a href="tel:+919667492046" style="color:#ffffff;text-decoration:none;">
                                    +91 9667492046
                                </a>
                            </p>

                            <p style="margin:8px 0;color:#ffffff;">
                                <i class="fa fa-globe" style="margin-right:8px;"></i>
                                <a href="https://www.pspathlab.com" style="color:#ffffff;text-decoration:none;">
                                    www.pspathlab.com
                                </a>
                            </p>

                            <p style="margin:8px 0;color:#ffffff;">
                                <i class="fa fa-envelope" style="margin-right:8px;"></i>
                                <a href="mailto:info@pspathlab.com" style="color:#ffffff;text-decoration:none;">
                                    info@pspathlab.com
                                </a>
                            </p>

                            <hr style="border:none;border-top:1px solid hsla(180, 25%, 92%, 0.3);margin:20px 0;">

                            <p style="margin:0;color:#ffffff;">
                                Thank you for trusting <strong>PS PATHLAB</strong>
                            </p>

                            <p style="margin:10px 0 0;color:#ffffff;">
                                Team PS PATHLAB
                            </p>

                            <p style="margin:5px 0 0;color:#d7e5ff;font-size:13px;">
                                Health to Happiness
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>