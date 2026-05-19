<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SymptomRecord extends Model
{
    protected $fillable = ['user_id', 'fatigue', 'swelling', 'nausea', 'low_urine', 'shortness_of_breath', 'severity', 'notes', 'recorded_at'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
