<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image_path',
        'is_active',
        'lab_id',
        'header_logo',
        'footer_logo',
    ];
    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
