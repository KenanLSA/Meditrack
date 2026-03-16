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

    public static function map($query) {

        $appointments = $query
            ->join('patients', 'patients.id', '=', 'appointments.patient_id')
            ->join('users', 'users.id', '=', 'appointments.assigned_to')
            ->join('locations', 'locations.id', '=', 'appointments.location_id')
            ->select([
                'appointments.id as id',
                'appointments.reference as reference',
                'patients.last_name',
                'patients.first_name',
                'users.name as doctor',
                'appointments.date',
                'appointments.start_time',
                'appointments.end_time',
                'locations.name as location',
                'appointments.consultation_type',
                'appointments.remarks',
                'appointments.status',
                'appointments.patient_id'
            ]
        )->orderByDesc('appointments.created_at')->get();

        return $appointments->map(function ($a) {
            return [
                'id' => $a->id,
                'patient_id' => $a->patient_id,
                'reference' => $a->reference,
                'patient_name' => $a->first_name.' '.$a->last_name,
                'date' => $a->date,
                'time_slot' => $a->start_time.' - '.$a->end_time,
                'doctor' => $a->doctor,
                'location' => $a->location,
                'consultation_type' => $a->consultation_type,
                'remarks' => $a->remarks,
                'status' => $a->status
            ];
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function owner() {
        return $this->belongsTo(User::class, 'assigned_to');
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
