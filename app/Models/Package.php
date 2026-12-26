<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PackageMapping;


class Package extends Model
{
   protected $fillable = [
        'package_name',
        'package_code',
        'description',
        'category_ids',
        'subcategory_ids',
        'test_ids',
        'total_parameter',
        'image',
        'preparation',
        'sample_types',
        'mrp_price',
        'offer_price',
        'reporting_time',
        'status',
        'is_public',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'category_ids' => 'array',
        'subcategory_ids' => 'array',
        'test_ids' => 'array',
        'sample_types' => 'array',
    ];

    public function categories()
	{
	    return $this->belongsToMany(PackageCategory::class, 'package_category_package', 'package_id', 'category_id');
	}

	public function tests()
	{
	    return $this->belongsToMany(Test::class, 'package_test', 'package_id', 'test_id');
	}
	public function createdBy()
	{
	    return $this->belongsTo(\App\Models\User::class, 'created_by');
	}

	public function updatedBy()
	{
	    return $this->belongsTo(\App\Models\User::class, 'updated_by');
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
	public function packageMappings()
	{
	    return $this->hasMany(PackageMapping::class, 'package_id');
	}

    public function getReportingTimeAttribute($value): ?string
    {
        return $value !== null ? format_reporting_time($value, $value) : null;
    }
}
