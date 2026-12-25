<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportHeader extends Model
{
    protected $fillable = [
        'lab_id',
        'header_image',
        'footer_image',
        'active',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
