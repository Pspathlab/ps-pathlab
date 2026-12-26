<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionBoy extends Model
{
    protected $fillable = [
        'full_name', 'father_name', 'dob', 'gender', 'contact_number', 'alternate_number',
        'email', 'permanent_address', 'current_address', 'aadhar_no', 'pan_no',
        'driving_license_no', 'police_verified', 'aadhaar_card', 'pan_card',
        'driving_license', 'photo', 'employee_id', 'joining_date', 'status',
        'assigned_area', 'shift_timing', 'supervisor', 'bank_name',
        'account_holder_name', 'account_number', 'ifsc_code', 'vaccinated',
        'experience', 'training_completed', 'created_by'
    ];
    protected static function boot()
	{
	    parent::boot();

	    static::creating(function ($model) {
	        if (empty($model->employee_id)) {
	            $model->employee_id = \App\Services\EmployeeIdService::generateNext();
	        }
	        $model->created_by = auth()->id();
	    });
	}
	public function creator()
	{
	    return $this->belongsTo(User::class, 'created_by');
	}


}

