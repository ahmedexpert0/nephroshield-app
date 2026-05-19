<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientMedication extends Model
{
    protected $fillable = ['user_id', 'kidney_medication_id', 'dosage', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function drugInfo()
    {
        return $this->belongsTo(KidneyMedication::class, 'kidney_medication_id');
    }

    // سجلات الالتزام لهذا الدواء بالتحديد
    public function adherenceLogs()
    {
        return $this->hasMany(MedicationAdherenceLog::class);
    }
}
