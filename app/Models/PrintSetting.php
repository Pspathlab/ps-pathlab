<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrintSetting extends Model
{
	protected $table = 'lab_print_settings';
    protected $fillable = [
        'print_logo',
        'lab_name',
        'address',
        'phone',
        'email',
        'website',
    ];
}
