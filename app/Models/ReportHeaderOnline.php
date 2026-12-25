<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportHeaderOnline extends Model
{
    use HasFactory;

    protected $table = 'report_headers_online';

    protected $fillable = [
        'lab_id',
        'title',
        'header_image',
        'footer_image',
        'active',
        'created_by',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    // Optional relations
    public function lab()
    {
        return $this->belongsTo(\App\Models\Lab::class, 'lab_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Auto-fill created_by when creating
    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check() && empty($model->created_by)) {
                $model->created_by = auth()->id();
            }
        });
    }
}
