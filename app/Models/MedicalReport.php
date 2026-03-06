<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalReport extends Model
{
    protected $fillable = [
        'appointment_id',
        'consultation_for',
        'medical_history',
        'examination',
        'investigations',
        'ultrasound',
        'diagnosis',
        'prescription',
        'plan'
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
