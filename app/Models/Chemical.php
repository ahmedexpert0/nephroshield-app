<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chemical extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_mercury',
        'lutein_zeaxanthin',
        'urinary_cadmium',
        'lycopene',
        'vitamin_e',
        'sodium',
        'blood_lead',
        'blood_cadmium',
        'blood_selenium',
        'vitamin_d',
        'blood_cobalt',
        'vitamin_a',
        'silicon',
    ];

    /**
     * The patient this chemical record belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}