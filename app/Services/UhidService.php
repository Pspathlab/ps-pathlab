<?php
namespace App\Services;

use App\Models\Patient;

class UhidService
{
    public static function generate(): string
    {
        $year = now()->format('y');
        $month = now()->format('m');

        $lastUhid = Patient::orderBy('id', 'desc')->value('uhid'); // safer by ID

        if ($lastUhid) {
            $lastSerial = (int) substr($lastUhid, -3);
            $serial = str_pad($lastSerial + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $serial = '001';
        }

        return "{$year}{$month}{$serial}";
    }
}
