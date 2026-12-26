<?php

namespace App\Mail;

use App\Models\Ad;
use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use setasign\Fpdi\Tcpdf\Fpdi;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AppointmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
         if (!$this->appointment->invoice_token) {

            $this->appointment->invoice_token = Str::uuid();

            $this->appointment->save();
        }
    }

    // public function build()
    // {
    //     $this->appointment->loadMissing([
    //         'patient',
    //         'lab',
    //         'items.labTestMapping.test',
    //         'items.directTest',
    //         'items.package',
    //     ]);

    //     $pdf = Pdf::loadView('pdfs.appointment_details', [
    //         'appointment' => $this->appointment,
    //         'patient' => $this->appointment->patient,
    //     ])->setOptions([
    //         'isRemoteEnabled' => true,
    //     ]);

    //     $tempPdf = storage_path('app/temp_appointment_'.$this->appointment->id.'.pdf');

    //     file_put_contents($tempPdf, $pdf->output());

    //     $protectedPdf = new Fpdi();
    //     $protectedPdf->SetCreator('PSPathLab');
    //     $protectedPdf->SetAuthor('PSPathLab');
    //     $protectedPdf->SetTitle('Appointment Invoice');
    //     $protectedPdf->SetMargins(0, 0, 0);
    //     $protectedPdf->SetAutoPageBreak(false);

    //     // $password = trim((string) $this->appointment->patient?->mobile);

    //     // if ($password !== '') {
    //     //     $protectedPdf->SetProtection([], $password, 'PSPATHLAB_OWNER');
    //     // }

    //     // $pageCount = $protectedPdf->setSourceFile($tempPdf);

    //     // for ($i = 1; $i <= $pageCount; $i++) {
    //     //     $tpl = $protectedPdf->importPage($i);
    //     //     $size = $protectedPdf->getTemplateSize($tpl);

    //     //     $protectedPdf->AddPage($size['orientation'], [
    //     //         $size['width'],
    //     //         $size['height'],
    //     //     ]);

    //     //     $protectedPdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
    //     // }

    //     // $protectedPdfContent = $protectedPdf->Output('', 'S');

    //     if (file_exists($tempPdf)) {
    //         unlink($tempPdf);
    //     }

    //     $activeAd = Ad::where('is_active', true)->latest()->first();

    //     return $this->subject('Your Appointment Confirmation & Invoice')
    //         ->view('emails.appointment.confirmation', [
    //             'appointment' => $this->appointment,
    //             'activeAd' => $activeAd,
    //         ])
    //         ->attachData($protectedPdfContent, 'appointment_invoice.pdf', [
    //             'mime' => 'application/pdf',
    //         ]);
    // }

    // public function build()
    // {
    //     $this->appointment->loadMissing([
    //         'patient',
    //         'lab',
    //         'items.labTestMapping.test',
    //         'items.directTest',
    //         'items.package',
    //     ]);

    //     $pdf = Pdf::loadView('pdfs.appointment_details', [
    //         'appointment' => $this->appointment,
    //         'patient' => $this->appointment->patient,
    //     ])->setOptions([
    //         'isRemoteEnabled' => true,
    //     ]);

    //     $pdfContent = $pdf->output();

    //     $activeAd = Ad::where('is_active', true)->latest()->first();

    //     return $this->subject('Your Appointment Confirmation & Invoice')
    //         ->view('emails.appointment.confirmation', [
    //             'appointment' => $this->appointment,
    //             'activeAd' => $activeAd,
    //         ])
    //         ->attachData($pdfContent, 'appointment_invoice.pdf', [
    //             'mime' => 'application/pdf',
    //         ]);
    // }


    public function build()
    {
        $this->appointment->loadMissing([
            'patient',
            'lab',
            'items.labTestMapping.test',
            'items.directTest',
            'items.package',
        ]);

        // Generate token only once
        if (!$this->appointment->invoice_token) {
            $this->appointment->invoice_token = Str::uuid();
        }

        // Generate PDF only if it doesn't already exist
        // if (!$this->appointment->invoice_pdf_path) {

        //     $pdf = Pdf::loadView('pdfs.appointment_details', [
        //         'appointment' => $this->appointment,
        //         'patient'     => $this->appointment->patient,
        //     ])->setOptions([
        //         'isRemoteEnabled' => true,
        //     ]);

        //     $fileName = 'invoices/' . $this->appointment->invoice_token . '.pdf';

        //     Storage::disk('public')->put(
        //         $fileName,
        //         $pdf->output()
        //     );

        //     $this->appointment->invoice_pdf_path = $fileName;
        // }

        $this->appointment->save();

        $activeAd = Ad::where('is_active', true)
            ->latest()
            ->first();

        return $this->subject('Appointment Confirmation')
            ->view('emails.appointment.confirmation', [
                'appointment' => $this->appointment,
                'activeAd'    => $activeAd,
            ]);
    }
}
