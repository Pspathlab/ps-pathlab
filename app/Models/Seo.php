<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Seo extends Model
{
    use HasFactory;

    protected $fillable = [
        'target_url',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'alt_tag',
        'extra_meta',
        'canonical_code',
    ];

    protected static function booted()
    {
        static::saving(function ($seo) {
            $base = 'https://www.pspathlab.com/';
            $seo->target_url = Str::start($seo->target_url, $base);
        });
    }
}
