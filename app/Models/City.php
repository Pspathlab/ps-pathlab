<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{ 
	protected $fillable = [
        'name',
        'url',
        'about_city',
        'status',
        'state_id',  
    ];
	public function state()
	{
	    return $this->belongsTo(State::class);
	}

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('all_cities');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('all_cities');
        });
    }
}
