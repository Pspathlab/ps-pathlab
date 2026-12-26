<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'type',
        'package_id',
        'test_id',
        'mrp',
        'percent',
        'flat',
        'final_price',
        'test_status',
        'barcode',
        'sample_status',
        'priority',
        'first_printed_by',
        'first_printed_at',
        'report_file',
        'report_status',
        'report_uploaded_by',
        'report_uploaded_at',
        'report_approved_by',
        'report_approved_at',
        'remark',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }
     public function package()
    {
        return $this->belongsTo(Package::class,);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function packageTests()
    {
        return $this->belongsToMany(Test::class, 'package_test_mappings', 'booking_test_id', 'test_id');
    }
    // Items inside package
    public function items()
    {
        return $this->hasMany(BookingTestItem::class, 'booking_test_id');
    }

    public function firstPrintedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'first_printed_by');
    }


}
