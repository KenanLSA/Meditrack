<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'appointment_id', 
        'consultation_fee',
        'additional_services'
    ];

    public function appointment(): BelongsTo {
        return $this->belongsTo(Appointment::class);
    }

    public function tests() {
        return $this->belongsToMany(MedicalTest::class, 'invoice_medical_test')
            ->withTimestamps();
    }
}
