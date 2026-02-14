<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = ['date', 'start_time'];

    public static function generate_reference() {
        $prefix = 'AP-';
        $current_month = date('m');

        $latest_ref = Appointment::latest('reference')->first();

        $latest_ref_end = $latest_ref ? (int) explode("-", $latest_ref['reference'])[2] : 0;

        $new_latest_end = $latest_ref_end + 1;

        $suffix = $new_latest_end < 10 ? '0'.$new_latest_end : $new_latest_end;

        return $prefix.$current_month.'-'.$suffix;
    }
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
