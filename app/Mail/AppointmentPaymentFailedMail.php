<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentPaymentFailedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function build()
    {
        $this->appointment->loadMissing(['patient']);

        return $this->subject('Your appointment has been cancelled due to payment failure')
            ->view('emails.appointment.payment-failed', [
                'appointment' => $this->appointment,
            ]);
    }
}
