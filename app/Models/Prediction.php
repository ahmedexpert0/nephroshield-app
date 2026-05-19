<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    protected $table = 'predictions';
    
    protected $fillable = [
        'user_id',
        'ai_model_id',
        'clinical_record_id',
        'prediction_horizon_months',
        'risk_score',
        'risk_class',
        'explanation',
        'recorded_at'
    ];

    protected $casts = [
        'risk_score' => 'float',
        'recorded_at' => 'datetime',
        'prediction_horizon_months' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function aiModel()
    {
        return $this->belongsTo(AIModel::class);
    }
    
    public function clinicalRecord()
    {
        return $this->belongsTo(ClinicalRecord::class);
    }
}