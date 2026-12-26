<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
     use HasFactory;

    protected $fillable = ['name', 'specialty_category_id'];

    public function category()
    {
        return $this->belongsTo(SpecialtyCategory::class, 'specialty_category_id');
    }
}
