<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'tanggal_periksa',
        'jenis_gula_darah',
        'gula_darah',
        'asam_urat',
        'kolesterol',
        'catatan',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function correctionRequests()
    {
        return $this->hasMany(CorrectionRequest::class);
    }
}