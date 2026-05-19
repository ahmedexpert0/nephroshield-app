<?php
// app/Models/PatientProfile.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PatientProfile extends Model
{
    protected $fillable = [
        'user_id',
        
        // FIRST-TIME STATIC FIELDS (filled by doctor during registration)
        'gender',              // 'male' or 'female' - maps to sex_male in AI model
        'birth_year',          // Year of birth - used to calculate age (RIDAGEYR)
        'height_cm',           // Height in centimeters - static reference
        'weight_kg',           // Weight in kilograms - baseline weight
        'bpq020',              // Ever told you have hypertension? 1=Yes, 2=No
        'diq010',              // Doctor told you have diabetes? 1=Yes, 2=No, 3=Borderline
        'has_diabetes_med',    // Taking diabetes medication? 0=No, 1=Yes
        'has_nsaid',           // Taking NSAID medication? 0=No, 1=Yes
        'has_ace_arb',         // Taking ACE/ARB medication? 0=No, 1=Yes
        'total_medications',   // Count of all current medications
    ];

    protected $casts = [
        'birth_year' => 'integer',
        'height_cm' => 'float',
        'weight_kg' => 'float',
        'bpq020' => 'integer',
        'diq010' => 'integer',
        'has_diabetes_med' => 'boolean',
        'has_nsaid' => 'boolean',
        'has_ace_arb' => 'boolean',
        'total_medications' => 'integer',
    ];

    // Calculate age from birth year
    public function getAgeAttribute()
    {
        if (!$this->birth_year) {
            return null;
        }
        return Carbon::now()->year - $this->birth_year;
    }

    // Calculate BMI from height and weight
    public function getBmiAttribute()
    {
        if (!$this->height_cm || !$this->weight_kg) {
            return null;
        }
        $heightM = $this->height_cm / 100;
        return round($this->weight_kg / ($heightM * $heightM), 1);
    }

    // Get BMI category
    public function getBmiCategoryAttribute()
    {
        $bmi = $this->bmi;
        if (!$bmi) return null;
        
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    // Get sex_male value for AI model (1=male, 0=female)
    public function getSexMaleAttribute()
    {
        return $this->gender === 'male' ? 1 : 0;
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Clinical Records (dynamic measurements)
    public function clinicalRecords()
    {
        return $this->hasMany(ClinicalRecord::class, 'user_id', 'user_id');
    }
}