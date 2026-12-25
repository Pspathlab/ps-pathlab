<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandingSetting extends Model
{
    protected $fillable = [
        'site_logo',
        'slider_images',
    ];

    protected $casts = [
        'slider_images' => 'array',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('branding_setting');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('branding_setting');
        });
    }
}
