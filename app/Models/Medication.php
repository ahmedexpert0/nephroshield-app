<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'has_diabetes_medication',
        'has_cardio_medication',
        'has_diuretic',
        'total_medications',
    ];

    /**
     * Medication record belongs to a patient
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}