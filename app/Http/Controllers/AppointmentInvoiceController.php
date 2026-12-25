<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class AppointmentInvoiceController extends Controller
{
    // public function show(Appointment $appointment)
    // {
    //     $appointment->loadMissing([
    //         'patient',
    //         'lab',
    //         'items.labTestMapping.test',
    //         'items.directTest',
    //         'items.package',
    //     ]);

    //     $pdf = Pdf::loadView('pdfs.appointment_details', [
    //         'appointment' => $appointment,
    //         'patient' => $appointment->patient,
    //     ])->setOptions([
    //         'isRemoteEnabled' => true,
    //     ]);

    //     return $pdf->stream('appointment-invoice-' . $appointment->id . '.pdf');
    // }


//     public function show(Appointment $appointment)
//     {
//         $appointment->load([
//             'patient',
//             'lab',
//             'items.labTestMapping.test',
//             'items.directTest',
//             'items.package',
//         ]);

//         // $pdf = Pdf::loadView(
//         //     'pdfs.appointment_details',
//         //     [
//         //         'appointment' => $appointment,
//         //         'patient' => $appointment->patient,
//         //     ]
//         // )->setOptions([
//         //     'isRemoteEnabled' => true,
//         // ]);

//         return response(
//             $pdf->output(),
//             200,
//             [
//                 'Content-Type' => 'application/pdf',
//                 'Content-Disposition' => 'inline; filename="appointment-invoice-'.$appointment->id.'.pdf"',
//             ]
//         );
//     }

//  public function showInvoice($token)
//     {
//         $appointment = Appointment::where(
//             'invoice_token',
//             $token
//         )->firstOrFail();

//         // Reuse existing PDF logic
//         return $this->show($appointment);
//     }

public function showInvoice($token)
{
    
    $appointment = Appointment::where(
        'invoice_token',
        $token
    )->firstOrFail();

    if (!$appointment->invoice_pdf_path ||
        !Storage::disk('public')->exists($appointment->invoice_pdf_path)) {

        abort(404, 'Invoice PDF not found');
    }

    return response()->file(
        storage_path(
            'app/public/'.$appointment->invoice_pdf_path
        ),
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
        ]
    );
}
}
