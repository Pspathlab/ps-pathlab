<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeAnnouncement extends Model
{
	    protected $fillable = [
	    'display_popup',
	    'title',
	    'button_name',
	    'display_image',
	    'announcement_message',
	    'announcement_image',
	    'link',
	    'display_query_form',
	    'query_form_fields',
	];
	protected $casts = [
	    'display_popup' => 'boolean',
	    'display_query_form' => 'boolean',
	    'display_image' => 'boolean',
	    'query_form_fields' => 'array',
	];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('home_announcement');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('home_announcement');
        });
    }
}
