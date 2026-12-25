<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
   protected $fillable = [
        'category_name',
        'image',
        'status',
        'is_public',
    ];

    public function packageSubcategories()
    {
        return $this->hasMany(PackageSubcategory::class, 'package_category_id');
    }
}
