<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialtyCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'order',
    ];

    public function specialties()
    {
        return $this->hasMany(Specialty::class);
    }
}
