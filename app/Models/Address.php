<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'patient_id',
        'tag',
        'full_address',
        'city',
        'state',
        'country',
        'pin_code',
        'is_default'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
