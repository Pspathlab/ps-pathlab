<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'test_type', 'test_name', 'test_code', 'department_id', 'sub_department_id',
        'sample_type', 'sample_collection_instructions', 'test_description', 'multiple_test_names', 'including_parameter', 'image',
        'status', 'show_to_public', 'popular'
    ];

    protected $casts = [
        'multiple_test_names' => 'array',
        'including_parameter' => 'array',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function subDepartment()
    {
        return $this->belongsTo(SubDepartment::class);
    }
    protected static function booted(): void
    {
        static::creating(function ($test) {
            if (auth()->check()) {
                $test->created_by = auth()->id();
                $test->updated_by = auth()->id();
            }
        });
        static::updating(function ($test) {
            if (auth()->check()) {
                $test->updated_by = auth()->id();
            }
        });
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function labTestMappings()
    {
        return $this->hasMany(LabTestMapping::class, 'test_id');
    }
    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_test');
    }

    public function healthConcerns()
    {
        return $this->belongsToMany(HealthConcern::class, 'health_concern_test');
    }



}
