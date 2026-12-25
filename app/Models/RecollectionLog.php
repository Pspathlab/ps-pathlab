<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecollectionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_test_id',
        'booking_test_item_id',
        'user_id',
        'remark',
        'recollected_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
