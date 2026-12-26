<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$booking = \App\Models\Booking::with([
    'patient',
    'client',
    'doctor',
    'collectioncentre',
    'collectionboy',
    'labCenter',
    'payments',
    'bookingTests.test',
    'bookingTests.package',
    'createdBy',
])->latest()->first();

if (!$booking) {
    echo "No booking found\n";
    exit;
}

echo "Testing booking ID: " . $booking->id . " (Order ID: " . $booking->order_id . ")\n";

try {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bookings.print', [
        'booking' => $booking,
        'isPdf' => true,
    ])
    ->setPaper('a4', 'portrait')
    ->setOptions([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true,
        'defaultFont' => 'DejaVu Sans',
    ]);

    $output = $pdf->output();
    file_put_contents(__DIR__ . '/test_output.pdf', $output);
    echo "SUCCESS: PDF generated! Size: " . strlen($output) . " bytes\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}
