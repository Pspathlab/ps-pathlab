<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Your PS PATHLAB Invoice</title>
    <style>
        /* Reset styles to ensure cross-client consistency */
        body, table, td, p, a { text-size-adjust: 100%; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse !important; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #f4f6f8; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        
        /* Mobile Responsive adjustments */
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; padding: 10px !important; }
            .fluid { max-width: 100% !important; height: auto !important; }
            .content-padding { padding-left: 20px !important; padding-right: 20px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8;">

    <!-- Email Wrapper -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f6f8; padding: 30px 0;">
        <tr>
            <td align="center">
                
                <!-- Main Email Body Container -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" class="email-container" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); overflow: hidden;">
                    
                    <!-- Header/Brand Banner -->
                    <tr>
                        <td align="center" style="background-color: #0056b3; padding: 30px 20px; border-bottom: 3px solid #28a745;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 26px; font-weight: 700; letter-spacing: 1px;">PS PATHLAB</h1>
                            <p style="margin: 5px 0 0 0; color: #e1f0ff; font-size: 13px; font-style: italic;">Health to Happiness</p>
                        </td>
                    </tr>

                    <!-- Content Body -->
                    <tr>
                        <td class="content-padding" style="padding: 35px 40px; color: #333333; font-size: 15px; line-height: 1.6;">
                            
                            <p style="margin-top: 0;">Dear <strong>{{ $booking->patient->title }} {{ $booking->patient->first_name }} {{ $booking->patient->last_name }}</strong>,</p>
                            
                            <p>Thank you for choosing PS PATHLAB. Your medical invoice has been successfully generated and is attached to this email.</p>
                            
                            <!-- Invoice Info Card Box -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f8fafd; border-left: 4px solid #0056b3; margin: 25px 0; border-radius: 4px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h3 style="margin-top: 0; margin-bottom: 15px; color: #0056b3; font-size: 16px;">Invoice Details</h3>
                                        
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="font-size: 14px; line-height: 20px; color: #555555;">
                                            <tr>
                                                <td width="40%" style="padding-bottom: 8px;"><strong>Invoice No.:</strong></td>
                                                <td style="padding-bottom: 8px; color: #222222;">{{ $booking->invoice_number ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 8px;"><strong>Date & Time:</strong></td>
                                                <td style="padding-bottom: 8px; color: #222222;">{{ $booking->created_at ? $booking->created_at->format('d-m-Y h:i A') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Patient Name:</strong></td>
                                                <td style="color: #222222;">{{ $booking->patient->title }} {{ $booking->patient->first_name }} {{ $booking->patient->last_name }}</td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>
                            </table>

                            <!-- Privacy / Password Security Box -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #fff9e6; border: 1px solid #ffe8a1; border-radius: 4px; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 15px; font-size: 14px; color: #664d03; line-height: 1.5;">
                                        <span style="font-size: 16px; margin-right: 5px;">🔒</span> 
                                        <strong>Privacy & Security Notice:</strong><br>
                                        Your e-Invoice PDF is encrypted for your confidentiality. To open the attachment, please use your <strong>registered mobile number</strong> as the password.
                                        <div style="margin-top: 8px; font-family: monospace; background-color: rgba(0,0,0,0.04); padding: 4px 8px; display: inline-block; border-radius: 3px; color: #000000; font-weight: bold;">
                                            Password: {{ $booking->patient->mobile }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p>If you have any questions or require assistance regarding your billing or diagnostic reports, please do not hesitate to contact our support desk.</p>
                            
                            <p style="margin-bottom: 0;">Warm regards,<br>
                            <strong>Team PS PATHLAB</strong></p>

                        </td>
                    </tr>

                    <!-- Promotional Dynamic Advertisement Banner -->
                    @if($activeAd)
                    <tr>
                        <td align="center" style="padding: 0 40px 30px 40px;">
                            <a href="{{ $activeAd->link ?? '#' }}" target="_blank" style="text-decoration: none; display: block;">
                                <img src="{{ asset('storage/' . $activeAd->image_path) }}" 
                                     alt="{{ $activeAd->title }}" 
                                     width="520"
                                     class="fluid"
                                     style="max-width: 100%; height: auto; border-radius: 6px; display: block; border: 0;">
                            </a>
                        </td>
                    </tr>
                    @endif

                    <!-- Matching Designed Footer -->
                    <tr>
                        <td style="background-color: #0056b3; border-top: 3px solid #28a745; padding: 30px 40px; color: #ffffff;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="font-size: 14px; line-height: 24px;">
                                <tr>
                                    <td style="padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.15); color: #e1f0ff; font-weight: bold; font-size: 16px;">
                                        PS PATHLAB Contact Desk
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 15px; color: #e1f0ff;">
                                        <span style="color: #ffffff; margin-right: 5px;">📍</span> 198, Deepali Enclave, Pitampura, Delhi – 110034<br>
                                        <span style="color: #ffffff; margin-right: 5px;">📞</span> +91 9667492046<br>
                                        <span style="color: #ffffff; margin-right: 5px;">✉️</span> <a href="mailto:info@pspathlab.com" style="color: #ffffff; text-decoration: underline;">info@pspathlab.com</a><br>
                                        <span style="color: #ffffff; margin-right: 5px;">🌐</span> <a href="https://www.pspathlab.com" target="_blank" style="color: #ffffff; text-decoration: underline;">www.pspathlab.com</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>

                <!-- Automated System Footnote -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" class="email-container" style="color: #999999; font-size: 11px; text-align: center; margin-top: 20px;">
                    <tr>
                        <td>
                            This is an automated transaction notification. Please do not reply directly to this email address.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>