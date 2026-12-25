<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingTestItem extends Model
{
    use HasFactory;
    protected $table = 'booking_test_items';
    protected $guarded = [];

    protected $fillable = [
        'booking_test_id',
        'test_id',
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

    public function bookingTest()
    {
        return $this->belongsTo(BookingTest::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function firstPrintedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'first_printed_by');
    }
    
    public function booking()
    {
        return $this->hasOneThrough(
            Booking::class,
            BookingTest::class,
            'id',             // Foreign key on BookingTest
            'id',             // Foreign key on Booking
            'booking_test_id',// Local key on BookingTestItem
            'booking_id'      // Local key on BookingTest
        );
    }

    public static function standaloneTests()
    {
        return BookingTest::where('type', 'test')->get()->map(function($test) {
            $item = new self();
            $item->id = $test->id;
            $item->booking_test_id = $test->id;
            $item->test_id = $test->test_id;
            $item->test_status = $test->test_status;
            $item->mrp = $test->mrp;
            $item->final_price = $test->final_price;
            $item->bookingTest = $test;
            $item->test = $test->test;
            return $item;
        });
    }
}
