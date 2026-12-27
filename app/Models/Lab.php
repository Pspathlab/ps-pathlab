<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lab extends Model
{
	use HasFactory;
	protected $fillable = [
	    'name', 'url', 'website_link', 'office_email', 'office_phone', 'contact_person', 'contact_person_number',
	    'cc_emails', 'bcc_emails', 'ambulance_service', 'state', 'city', 'pincode', 'address', 'lab_services',
	    'certification', 'ultrasound_time', 'off_day', 'lab_timing', 'sunday_lab_timing', 'payment_mode', 'description',
	    'trust_matter', 'logo', 'lab_certificate', 'lab_photo', 'location', 'rating', 'landing_certifications',
	    'center_phone_number', 'home_collection_facility', 'home_collection_charges', 'home_collection_number',
	    'about_us', 'home_collection_timing', 'home_collection_sunday_timing', 'our_branches', 'services',
	    'facility', 'payment_modes', 'navigation', 'testimonials', 	    'extra_description', 'status', 'booking_status'
	];                                
		protected $casts = [
		    'services' => 'array',
		    'facility' => 'array',
		    'payment_modes' => 'array',
		    'landing_certifications' => 'array',
		    'logo' => 'array',
		    'lab_certificate' => 'array',
		    'lab_photo' => 'array',
		    'testimonials' => 'array',
		    'extra_description' => 'array',
		];

		    public static function booted()
				{
				    static::saving(function ($lab) {
				        $baseSlug = Str::slug($lab->name);
				        $slug = $baseSlug;
				        $count = 1;

				        while (Lab::where('url', $slug)->where('id', '!=', $lab->id)->exists()) {
				            $slug = $baseSlug . '-' . $count++;
				        }

				        $lab->url = $slug;
				    });
				    static::creating(function ($lab) {
				        $lab->created_by = auth()->id();
				    });
				    static::updating(function ($lab) {
				        $lab->updated_by = auth()->id();
				    });

				}
				public function labTimings()
				{
				    return $this->hasMany(\App\Models\LabTiming::class);
				}
				public function updater()
				{
				    return $this->belongsTo(User::class, 'updated_by');
				}
				public function creator()
				{
				    return $this->belongsTo(User::class, 'created_by');
				}
				public function packageMappings()
				{
				    return $this->hasMany(PackageMapping::class, 'lab_id');
				}
				public function labTestMappings()
			    {
			        return $this->hasMany(LabTestMapping::class);
			    }
			    public function getRouteKeyName()
			    {
			        return 'url'; 
			    }


}
