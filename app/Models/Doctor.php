<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
   protected $fillable = [
    'name',
    'email',
    'phone',
    'area_code',
    'address',
    'gender', 
    'dob', 
    'profile_photo',
    'qualification',
    'years_of_experience',
    'medical_registration_no',
    'registered_medical_council',
    'languages_known',
    'about', 
    'awards', 
    'memberships', 
    'previous_hospitals', 
    'degree_certificate',
    'medical_certificate', 
    'id_proof', 
    'specialty_id',
    'status', 
    'created_by',
];

public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}
public function specialty()
{
    return $this->belongsTo(Specialty::class);
}

}
