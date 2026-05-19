<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;


class Patient extends Model
{
    use SoftDeletes;
    use HasFactory; 

    protected $fillable = ['gender', 'age', 'created_by', 'user_id'];

    // Patient → Profile (1–1)
    public function profile()
    {
        return $this->hasOne(PatientProfile::class);
    }

    // Patient → Comorbidities (M–M)
    public function comorbidities()
    {
        return $this->belongsToMany(
            Comorbidity::class,
            'patient_comorbidities'
        )->withTimestamps();
    }

    // Patient → Clinical Records (1–M)
    public function clinicalRecords()
    {
        return $this->hasMany(ClinicalRecord::class);
    }

    // Patient → Predictions (1–M)
    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
    public function doctors()
    {
        return $this->belongsToMany(
            User::class,
            'doctor_patient',
            'patient_id',
            'doctor_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
