<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name', 'url', 'status', 'country_id', 'code', 'about'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

