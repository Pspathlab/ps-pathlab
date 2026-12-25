<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id', 
        'item_type', 
        'item_id', 
        'price', 
        'preferred_date', 
        'preferred_time', 
        'visit_type',    
    ];
    
    protected $casts = [
	    'preferred_date' => 'date',   // keep time as string to avoid cast quirks
	];
    
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
 
    public function labTestMapping()
	{
	    return $this->belongsTo(\App\Models\LabTestMapping::class, 'item_id');
	}

	// If item_id stores TEST ID
	public function directTest()
	{
	    return $this->belongsTo(\App\Models\Test::class, 'item_id');
	}

	// Access test through mapping
	public function mappedTest()
	{
	    return $this->labTestMapping?->test();
	}


    public function test()
	{
	    return $this->hasOneThrough(
	        \App\Models\Test::class,
	        \App\Models\LabTestMapping::class,
	        'id',       // Foreign key on lab_test_mappings (local key in AppointmentItem)
	        'id',       // Foreign key on tests
	        'item_id',  // Local key on AppointmentItem
	        'test_id'   // Local key on lab_test_mappings
	    );
	}

    public function package()
    {
        return $this->belongsTo(\App\Models\Package::class, 'item_id');
    }

    public function getNameAttribute()
	{
	    if ($this->item_type === 'test') {
	        // Use lab test mapping first
	        if ($this->labTestMapping && $this->labTestMapping->test) {
	            return $this->labTestMapping->test->test_name;
	        }
	        return 'Unknown Test';
	    }

	    if ($this->item_type === 'package') {
	        return $this->package
	            ? $this->package->package_name 
	            : 'Unknown Package';
	    }

	    return 'Unknown Item';
	}

	public function getResolvedTestAttribute()
	{
	    // First try mapping-based
	    if ($this->relationLoaded('labTestMapping') && $this->labTestMapping?->test) {
	        return $this->labTestMapping->test;
	    }

	    // Fallback to direct test
	    if ($this->relationLoaded('directTest') && $this->directTest) {
	        return $this->directTest;
	    }

	    return null;
	}

	
}
