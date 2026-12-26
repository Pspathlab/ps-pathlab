<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Mail\AppointmentPaymentFailedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CancelExpiredAppointmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Appointment $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function handle(): void
    {
        $appointment = Appointment::find($this->appointment->id);

        if ($appointment && $appointment->payment_status !== 'paid' && $appointment->appointment_status !== 'confirmed' && $appointment->appointment_status !== 'cancelled') {
            $appointment->payment_status = 'failed';
            $appointment->appointment_status = 'cancelled';
            $appointment->save();

            \App\Services\AppointmentEmailService::sendPaymentFailedEmail($appointment);
        }
    }
}
