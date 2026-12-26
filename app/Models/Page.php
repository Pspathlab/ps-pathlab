<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Page extends Model
{
     use HasFactory;

    protected $fillable = ['title', 'slug', 'description', 'category'];

    protected static function booted(): void
    {
        $clearCache = function () {
            \Illuminate\Support\Facades\Cache::forget('footer_quick_links');
            \Illuminate\Support\Facades\Cache::forget('footer_website_features');
            \Illuminate\Support\Facades\Cache::forget('footer_help');
            \Illuminate\Support\Facades\Cache::forget('footer_contact');
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }
}
