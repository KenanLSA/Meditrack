<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = ['date', 'start_time', 'end_time'];
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
