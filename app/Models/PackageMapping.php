<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageMapping extends Model
{

	protected $fillable = [
	    'package_id',
	    'lab_id',
	    'b2b_price',
	    'test_performing_location',
	    'test_performing_lab_name',
	    'other_lab_name',
	    'service_type',
	    'status',
	    'is_public',
	    'created_by',
	    'updated_by',
	];
	   public function createdBy()
	{
	    return $this->belongsTo(User::class, 'created_by');
	}

	public function updatedBy()
	{
	    return $this->belongsTo(User::class, 'updated_by');
	}

	public function package()
	{
	    return $this->belongsTo(Package::class);
	}

	public function lab()
	{
	    return $this->belongsTo(Lab::class, 'lab_id');
	}

	protected static function booted()
	{
	    static::creating(function ($model) {
	        $model->created_by = auth()->id();
	    });

	    static::updating(function ($model) {
	        $model->updated_by = auth()->id();
	    });
	}
	public function test()
{
    return $this->belongsTo(Test::class, 'test_id'); 
}

}
