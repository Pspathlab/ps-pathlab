<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\BookingTest;
use App\Models\Payment;

class Booking extends Model
{
    protected $fillable = [
	    'lab_center_id',
        'Collection_center_id',
	    'patient_id',
	    'doctor_id',
	    'client_id',
	    'collection_boy_id',
	    'document_path',
    	'total_mrp',
        'discount_percent',
        'discount_flat',
        'sub_total',
	    'discount_note',
	    'billing_type',
        'payment_type',
        'transaction_id',
        'payment_remarks',
	    'order_id',
	    'created_by',
	];

    protected $casts = [
        'document_path' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function collectioncentre()
    {
        return $this->belongsTo(CollectionCentre::class, 'collection_center_id');
    }

    public function labCenter()
    {
        return $this->belongsTo(Lab::class, 'lab_center_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'booking_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function collectionBoy()
    {
        return $this->belongsTo(CollectionBoy::class);
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'tests'); 
    }

    public function bookingTests()
    {
        return $this->hasMany(BookingTest::class, 'booking_id');
    }

    // All individual tests
    public function individualTests()
    {
        return $this->hasMany(BookingTest::class)->where('type', 'test');
    }

    // All package tests
    public function packageTests()
    {
        return $this->hasMany(BookingTest::class)->where('type', 'package');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    protected static function booted()
    {
        static::creating(function ($booking) {
            if (auth()->check()) {
                $booking->created_by = auth()->id();
            }
        });

        static::updating(function ($booking) {
            if (auth()->check()) {
                $booking->updated_by = auth()->id();
            }
        });
    }

    public function allTestsFlattened()
{
    $rows = collect();

    foreach ($this->bookingTests as $bt) {
        if ($bt->type === 'test' && $bt->test) {
            $rows->push([
                'booking_id' => $this->id,
                'patient_name' => $this->patient->fullName(),
                'uhid' => $this->patient->uhid,
                'test_name' => $bt->test->test_name,
                'test_code' => $bt->test->test_code,
                'type' => 'Test',
                'mrp' => $bt->mrp,
                'final_price' => $bt->final_price,
            ]);
        } elseif ($bt->type === 'package' && $bt->package) {
            $testIds = json_decode($bt->package->test_ids ?? '[]', true) ?: [];
            $tests = \App\Models\Test::whereIn('id', $testIds)->get();

            foreach ($tests as $t) {
                $rows->push([
                    'booking_id' => $this->id,
                    'patient_name' => $this->patient->fullName(),
                    'uhid' => $this->patient->uhid,
                    'test_name' => $t->test_name,
                    'test_code' => $t->test_code,
                    'type' => 'Package: ' . $bt->package->package_name,
                    'mrp' => $t->mrp_price ?? 0,
                    'final_price' => $bt->final_price,
                ]);
            }
        }
    }

    return $rows;
}


public function scopeSearch($query, $term)
{
    $term = "%{$term}%";

    return $query->whereHas('patient', fn($q) => $q->where('name', 'like', $term))
                 ->orWhereHas('doctor', fn($q) => $q->where('name', 'like', $term))
                 ->orWhereHas('lab_center', fn($q) => $q->where('name', 'like', $term))
                 ->orWhereHas('Collection_center', fn($q) => $q->where('centre_name', 'like', $term))
                 ->orWhereHas('bookingTests.test', fn($q) => $q->where('test_name', 'like', $term))
                 ->orWhereHas('bookingTests.package', fn($q) => $q->where('package_name', 'like', $term))
                 ->orWhereHas('bookingTests.items.test', fn($q) => $q->where('test_name', 'like', $term));
}


   
}
