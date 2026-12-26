<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageSubcategory extends Model
{
    protected $fillable = [
        'package_category_id',
        'name',
        'slug',
        'icon',
        'status'
    ];

    public function packageCategory()
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }
}
