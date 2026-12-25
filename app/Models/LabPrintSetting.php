<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabPrintSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_id',
        'header_logo',
        'lab_name',
        'footer_logo',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
