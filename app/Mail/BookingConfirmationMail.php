<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Ad;
use setasign\Fpdi\Tcpdf\Fpdi;


class BookingConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;

    /**
     * Create a new message instance.
     */
     public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    // public function build()
    // {
    //     // Generate PDF from Blade
    //     $pdf = Pdf::loadView('pdfs.booking_details', [
    //         'booking' => $this->booking,
    //         'patient' => $this->booking->patient,
    //     ])->setOptions([
    //             'isRemoteEnabled' => true,
    //         ]);
    //     $activeAd = Ad::where('is_active', true)->latest()->first();

    //     return $this->subject('Your Booking Confirmation')
    //                 ->view('emails.booking.confirmation', [
    //                 'booking' => $this->booking,
    //                 'activeAd' => $activeAd, 
    //             ]) 
    //                 ->attachData($pdf->output(), 'booking_details.pdf', [
    //                     'mime' => 'application/pdf',
    //                 ]);
    // }

    public function build()
    {
        /*
        |--------------------------------------------------------------------------
        | Generate PDF from Blade
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView('pdfs.booking_details', [

            'booking' => $this->booking,
            'patient' => $this->booking->patient,

        ])->setOptions([

            'isRemoteEnabled' => true,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Save temporary PDF
        |--------------------------------------------------------------------------
        */

        $tempPdf = storage_path(
            'app/temp_booking_'.$this->booking->id.'.pdf'
        );

        file_put_contents(
            $tempPdf,
            $pdf->output()
        );

        /*
        |--------------------------------------------------------------------------
        | Create protected PDF
        |--------------------------------------------------------------------------
        */

        $protectedPdf = new Fpdi();
        $protectedPdf->SetCreator('PSPathLab');
        $protectedPdf->SetAuthor('PSPathLab');
        $protectedPdf->SetTitle('Booking Details');
        $protectedPdf->SetMargins(0, 0, 0);
        $protectedPdf->SetAutoPageBreak(false);

        /*
        |--------------------------------------------------------------------------
        | Password = Registered Mobile Number
        |--------------------------------------------------------------------------
        */

        $password = trim(

            (string) $this->booking->patient->mobile
        );

        /*
        |--------------------------------------------------------------------------
        | Protect PDF
        |--------------------------------------------------------------------------
        */

        $protectedPdf->SetProtection(
            [],
            $password,
            'PSPATHLAB_OWNER'

        );


        /*
        |--------------------------------------------------------------------------
        | Import pages
        |--------------------------------------------------------------------------
        */

        $pageCount = $protectedPdf->setSourceFile(

            $tempPdf

        );


        for ($i = 1; $i <= $pageCount; $i++)
        {

            $tpl = $protectedPdf->importPage($i);


            $size = $protectedPdf->getTemplateSize(

                $tpl

            );


            $protectedPdf->AddPage(

                $size['orientation'],

                [

                    $size['width'],

                    $size['height']

                ]

            );


            $protectedPdf->useTemplate(

                $tpl,

                0,

                0,

                $size['width'],

                $size['height']

            );

        }


        /*
        |--------------------------------------------------------------------------
        | Protected PDF content
        |--------------------------------------------------------------------------
        */
        $protectedPdfContent = $protectedPdf->Output(
            '',

            'S'

        );
        unlink($tempPdf);
        /*
        |--------------------------------------------------------------------------
        | Advertisement
        |--------------------------------------------------------------------------
        */

        $activeAd = Ad::where(
            'is_active',
            true
        )->latest()->first();
        
        /*
        |--------------------------------------------------------------------------
        | Send Email
        |--------------------------------------------------------------------------
        */

        return $this->subject(
                'Your Booking Confirmation'

            )
            ->view(
                'emails.booking.confirmation',
                [
                    'booking' => $this->booking,
                    'activeAd' => $activeAd,
                ]
            )
            ->attachData(
                $protectedPdfContent,
                'booking_details.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Booking Confirmation Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.booking.confirmation',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}