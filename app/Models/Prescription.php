<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Prescription extends Model
{
    protected $fillable = [
        'appointment_id',
        'diagnosis',
        'medicines',
        'doctor_notes'
    ];

    protected $casts = [
        'medicines' => 'array'
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function tests() : BelongsToMany {
        return $this->belongsToMany(MedicalTest::class, 'prescription_medical_test');
    }
}
