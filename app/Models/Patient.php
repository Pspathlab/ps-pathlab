<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $fillable = [
        'uhid', 
        'title',
	    'first_name',
	    'middle_name',
	    'last_name',
	    'dob',
	    'age',
	    'gender',
	    'mobile',
	    'otp',
        'otp_expires_at',
	    'alternate_mobile',
	    'email',
	    'country',
	    'state',
	    'city',
	    'pin_code',
	    'full_address',
	    'created_by',
	    'updated_by',
    ];

     protected $hidden = [
        'otp',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
	    public function creator()
	{
	    return $this->belongsTo(User::class, 'created_by');
	}
	public function updater()
	{
	    return $this->belongsTo(User::class, 'updated_by');
	}
	public function uploaded_by_user()
	{
	    return $this->belongsTo(User::class, 'uploaded_by');
	}
	public function documents()
	{
	    return $this->hasMany(PatientDocument::class, 'patient_id');
	}
	public function getNameAttribute(): string
	{
	    $parts = array_filter([
	    	$this->title, 
	        $this->first_name,
	        $this->middle_name,
	        $this->last_name,
	    ]);

	    return implode(' ', $parts);
	}
	public function addresses()
	{
	    return $this->hasMany(Address::class);
	}


}