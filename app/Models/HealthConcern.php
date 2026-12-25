<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HealthConcern extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'image',
        'status',
    ];

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'health_concern_test');
    }
}
