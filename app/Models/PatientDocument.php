<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientDocument extends Model
{
    protected $fillable = [
        'patient_id',
        'name',
        'email',
        'phone',
        'service_type',
        'file_path',
        'uploaded_by',
    ];

    /**
     * The patient this document belongs to.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * The user who uploaded the document (optional)
     */
    public function uploaded_by_user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

}
