<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Scout\Searchable;

class Appointment extends Model
{
    use Searchable;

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
            ->with(['patient', 'location', 'owner'])
            ->orderByDesc('appointments.created_at')->get();

        return $appointments->map(function ($a) {

            $invoice_generated = Invoice::query()->where('appointment_id', $a->id)->exists();

            return [
                'id' => $a->id,
                'patient_id' => $a->patient_id,
                'reference' => $a->reference,
                'patient_name' => $a->patient->first_name.' '.$a->patient->last_name,
                'date' => $a->date,
                'time_slot' => Carbon::parse($a->start_time)->format('H:i').' - '.Carbon::parse($a->end_time)->format('H:i'),
                'doctor' => $a->owner->name,
                'location' => $a->location->name,
                'consultation_type' => $a->consultation_type,
                'remarks' => $a->remarks,
                'status' => $a->status,
                'invoice_generated' => $invoice_generated ? 'Yes' : 'No'
            ];
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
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

    public function toSearchableArray()
    {
        return [
            'reference' => $this->reference,
            'patient_first_name' => $this->patient->first_name,
            'patient_last_name' => $this->patient->last_name,
            'date' => $this->date
        ];
    }

    public function consultation()
    {
        return $this->hasOne(Consultation::class);
    }
}
