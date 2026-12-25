<?php

namespace App\Services;

use App\Models\CollectionBoy;

class EmployeeIdService
{
    public static function generateNext(): string
    {
        $last = CollectionBoy::orderByDesc('id')->first();
        $num = $last ? intval(substr($last->employee_id, 3)) + 1 : 1;
        return 'EMP' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}
