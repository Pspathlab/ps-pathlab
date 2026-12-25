<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTiming extends Model
{
   protected $fillable = [
        'lab_id', 'day', 'is_closed', 'slots',
    ];

    protected $casts = [
		    'slots' => 'array',
		];

    public function lab()
	{
	    return $this->belongsTo(\App\Models\Lab::class);
	}
}
