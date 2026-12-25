<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'client_name','contact_person','mobile_no','alternate_mobile_no',
        'email','address','city','state','pincode',
        'client_code','centre_name','centre_type','gst_no','pan_no','aadhaar_no',
        'agreement_copy','pan_card','aadhaar_card','centre_photos','owner_photo','visiting_card',
        'bank_name','account_holder_name','account_no','ifsc_code','upi_id',
        'status','created_by'
    ];

    protected $casts = [
        'centre_photos' => 'array',
        'status' => 'boolean',
    ];
    protected static function booted()
	{
	    static::creating(function ($client) {
	        $client->created_by = auth()->id();
	    });
	}
	public function creator()
	{
	    return $this->belongsTo(User::class, 'created_by');
	}


}
