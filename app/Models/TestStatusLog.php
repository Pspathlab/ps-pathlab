<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'booking_test_id',
        'booking_test_item_id',
        'status',
        'updated_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

