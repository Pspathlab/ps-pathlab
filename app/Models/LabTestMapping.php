<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTestMapping extends Model
{
    protected $fillable = [
        'lab_id', 'test_id', 'test_type', 'department', 'sub_department',
        'test_code', 'sample_type', 'mrp_price', 'b2b_price', 'offer_price',
        'tat', 'method', 'sample_collection_instructions', 'volume', 'time_of_collection',
         'reporting_time', 'test_preparation', 'special_instructions', 'container_name', 
         'sample_stability', 'nabl', 'nabh', 'applicable_gender', 'age_group', 'service_type', 
         'performing_location','external_lab_name', 'is_public', 'is_active', 'created_by', 'updated_by',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
     public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getReportingTimeAttribute($value): ?string
    {
        return $value !== null ? format_reporting_time($value, $value) : null;
    }
}
