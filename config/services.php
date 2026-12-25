<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],

    'msg91' => [
        'auth_key' => env('MSG91_AUTH_KEY'),
        'otp_template_id' => env('MSG91_TEMPLATE_ID'),
        'ca_bundle' => env('MSG91_CA_BUNDLE'),
        'appointment_template_id' => env('MSG91_APPOINTMENT_TEMPLATE_ID'),
        'booking_template_id' => env('MSG91_BOOKING_TEMPLATE_ID'),
        'whatsapp_integrated_number' => env('MSG91_NUMBER'),
        'whatsapp_template_name' => env('MSG91_WHATSAPP_TEMPLATE_NAME'),
        'whatsapp_url' => env('MSG91_WHATSAPP_URL', 'https://control.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/'),
    ],

];
