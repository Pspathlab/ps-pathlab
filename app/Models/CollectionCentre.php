<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CollectionCentre extends Model
{
    protected $fillable = [
        'centre_name','centre_code','labs','owner_name','contact_person','mobile_number',
        'alternate_number','email','address','city','state','pincode','gst_no','license_no',
        'agreement_copy','aadhaar_card','pan_card','license_copy','centre_photo',
        'bank_name','account_no','ifsc_code','google_map_link','opening_hours',
        'available_services','logo','status','created_by'
    ];

    protected $casts = [
        'labs' => 'array',
        'opening_hours' => 'array',
        'available_services' => 'array',
        'status' => 'boolean',
        'centre_photo' => 'array',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_by = auth()->id();
        });
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //  public function labs(): BelongsToMany
    // {
    //     return $this->belongsToMany(Lab::class, 'centre_lab', 'centre_id', 'lab_id');
    // }
}
