<?php

namespace App\Observers;

use App\Helpers\Msg91Helper;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        DB::afterCommit(function () use ($booking) {
            $booking->loadMissing('patient');

            if (! $booking->patient) {
                return;
            }
       
            Msg91Helper::sendBookingConfirmation([
                $booking->patient->mobile,
                $booking->patient->alternate_mobile,
            ], $booking);
        });
    }
}
