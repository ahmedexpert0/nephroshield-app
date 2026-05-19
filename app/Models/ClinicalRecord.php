<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicalRecord extends Model
{
    protected $fillable = [
        'user_id',
        'egfr',
        'creatinine',
        'urea',
        
        'albumin',
        'systolic_bp',
        'diastolic_bp',
        'cholesterol',
        'triglycerides',
        'hemoglobin',
        'glycohemoglobin',
        'uric_acid',
        'waist_circumference',
        
        'recorded_at'
    ];

    protected $dates = ['recorded_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
