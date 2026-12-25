<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
     protected $fillable = [
        'site_name',
        'search_distance',
        'primary_phone',
        'alt_phone',
        'website_email',
        'booking_form_email',
        'contact_form_email',
        'business_address',
        'copyright',
        'footer_about',

        // Social
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'youtube_url',
        'google_plus_url',
        'pinterest_url',

        // SEO
        'meta_title',
        'meta_keyword',
        'meta_description',
        'extra_meta',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('app_settings');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('app_settings');
        });
    }
}
