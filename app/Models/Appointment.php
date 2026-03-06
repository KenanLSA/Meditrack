<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'reference',
        'patient_id',
        'date',
        'start_time',
        'end_time',
        'location_id',
        'consultation_type',
        'assigned_to',
        'remarks',
        'status'
    ];

    public static function generate_reference() {
        $prefix = 'AP-';
        $current_month = date('m');

        $latest_ref = Appointment::latest('reference')->first();

        $latest_ref_end = $latest_ref ? (int) explode("-", $latest_ref['reference'])[2] : 0;

        $new_latest_end = $latest_ref_end + 1;

        $suffix = $new_latest_end < 10 ? '0'.$new_latest_end : $new_latest_end;

        return $prefix.$current_month.'-'.$suffix;
    }
    
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    public function medical_certificate() : HasOne
    {
        return $this->hasOne(MedicalCertificate::class);
    }

    public function medical_report() : HasOne
    {
        return $this->hasOne(MedicalReport::class);
    }
}
