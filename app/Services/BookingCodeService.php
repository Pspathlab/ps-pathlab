<?php

namespace App\Services;

use App\Models\Booking;

class BookingCodeService
{
    public static function generateReceipt(): string
    {
        $date = now()->format('dmY');
        $count = Booking::whereDate('created_at', now())->count() + 1;
        return 'REC/' . now()->format('dmY') . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public static function generateOrder(): string
    {
        $count = Booking::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count() + 1;

        return 'ORD/' . now()->format('my') . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
