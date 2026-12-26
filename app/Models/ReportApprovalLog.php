<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportApprovalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'booking_test_id',
        'booking_test_item_id',
        'status',
        'remark',
        'approved_by',
    ];

    protected $dates = [
        'approved_at',
    ];

    // Optional: Define relationship to user
    public function user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
