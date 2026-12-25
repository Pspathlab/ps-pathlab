<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
	    'image',
	    'image_link',
	    'show_query_form',
	    'page',
	    'status',
	    'form_name',
	    'form_email',
	    'form_phone',
	    'form_message',
    ];
}
