<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'appointment_type', 'location', 'lab_id',
        'preferred_date', 'preferred_time', 'home_sample_collection',
        'special_instructions', 'total_price', 'discount',
        'order_id', 'receipt_number', 'transaction_id', 'patient_address', 'payment_method',
        'payment_status', 'appointment_status', 'payment_link', 'payment_link_expires_at', 'created_by','invoice_token','invoice_pdf_path' ,
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'preferred_time' => 'datetime:H:i',
        'home_sample_collection' => 'boolean',
        'payment_link_expires_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AppointmentItem::class);
    }
    public function lab()
    {
        return $this->belongsTo(\App\Models\Lab::class, 'lab_id');
    }
    
    public function getItemsListAttribute()
    {
        return $this->items
            ->map(fn($item) => $item->name)
            ->implode(', ');
    }
    public function firstItem()
    {
        return $this->hasOne(AppointmentItem::class)
                    ->orderBy('preferred_date', 'asc')
                    ->orderBy('preferred_time', 'asc');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paymentLinkExpired():bool{
        if($this->payment_status === 'paid'){
            return false;
        }
        
        if(blank($this->payment_link_expires_at)){
            return false;
        }
        return $this->payment_link_expires_at->ispast();
    }


      
}
