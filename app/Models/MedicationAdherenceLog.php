<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationAdherenceLog extends Model
{
    protected $fillable = ['user_id', 'patient_medication_id', 'status', 'log_date', 'notes'];

    public function patientMedication()
    {
        return $this->belongsTo(PatientMedication::class);
    }
}
