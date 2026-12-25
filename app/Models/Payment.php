<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'booking_payments';

    protected $fillable = [
        'booking_id',
        'payment_type',
        'receipt_number',
        'amount',
        'transaction_id',
        'payment_remarks',
    ];

    /**
     * Relation: Each payment belongs to an booking.
     */
  
    public function booking()
	{
	    return $this->belongsTo(Booking::class, 'booking_id');
	}

}
