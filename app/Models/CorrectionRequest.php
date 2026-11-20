<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorrectionRequest extends Model
{
    protected $fillable = [
        'patient_id',
        'examination_id',
        'pesan',
        'status',
        'catatan_admin',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function examination()
    {
        return $this->belongsTo(Examination::class);
    }
}
