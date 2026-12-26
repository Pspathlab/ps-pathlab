<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\PrintSetting;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingPrintController extends Controller
{
    public function print(Booking $booking)
    {
        $booking->load([
            'patient',
            'doctor',
            'collectioncentre',
            'collectionboy',
            'client',
            'labCenter',
            'bookingTests.test',
            'bookingTests.package',
            'payments',
            'createdBy',
        ]);

        return view('bookings.print', compact('booking'));
    }
    
    public function show($id)
	{
	    $booking = Booking::with([
	        'patient', 'client', 'doctor', 
	        'collectioncentre', 'collectionboy', 
	        'payments', 'bookingTests.test',
            'bookingTests.package', 'createdBy'
	    ])->findOrFail($id);

	    $settings = PrintSetting::first();

	    return view('print', compact('booking', 'settings'));
	}

	public function printPdf($id)
    {
        $booking = Booking::with([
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
        ])->findOrFail($id);

        $pdf = Pdf::loadView('bookings.print', compact('booking'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
            ]);
        return $pdf->stream("booking-{$booking->id}.pdf");
    }


}




