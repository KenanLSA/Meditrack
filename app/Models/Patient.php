<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'reference',
        'last_name',
        'first_name',
        'nic',
        'age',
        'gender',
        'phone',
        'email',
        'address',
        'nationality',
        'remarks'
    ];

    public static function generate_reference() {
        $prefix = 'PA-';
        $current_month = date('m');

        $latest_ref = Patient::latest('reference')->first();

        $latest_ref_end = $latest_ref ? (int) explode("-", $latest_ref['reference'])[2] : 0;

        $new_latest_end = $latest_ref_end + 1;

        $suffix = $new_latest_end < 10 ? '0'.$new_latest_end : $new_latest_end;

        return $prefix.$current_month.'-'.$suffix;
    }

    public function get_full_name(Patient $patient) {
        return $patient->last_name.' '.$patient->first_name;
    }

    public function attachments() : HasMany {
        return $this->hasMany(Attachment::class);
    }
    
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
