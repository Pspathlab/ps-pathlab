<?php

namespace App\Observers;

use App\Helpers\Msg91Helper;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        DB::afterCommit(function () use ($appointment) {
            $appointment->loadMissing('patient');

            if (! $appointment->patient) {
                return;
            }
   
            Msg91Helper::sendAppointmentBooking([
                $appointment->patient->mobile,
                $appointment->patient->alternate_mobile,
            ], $appointment);

            Msg91Helper::sendAppointmentWhatsapp($appointment, [
                $appointment->patient->mobile,
                $appointment->patient->alternate_mobile,
            ]);
        });
    }
}
