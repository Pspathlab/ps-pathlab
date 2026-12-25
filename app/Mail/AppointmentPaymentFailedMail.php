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
        $this->appointment->loadMissing([
            'patient',
            'items.labTestMapping.test',
            'items.directTest',
            'items.package'
        ]);

        return $this->subject('⚠️ Payment Failed - Action Required')
            ->view('emails.appointment.payment-failed', [
                'appointment' => $this->appointment,
            ]);
    }
}
