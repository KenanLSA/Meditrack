<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attachment extends Model
{
    protected $fillable = ['title', 'path', 'patient_id'];

    public function patient() : BelongsTo {
        return $this->belongsTo(Patient::class);
    }
}
