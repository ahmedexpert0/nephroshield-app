<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KidneyMedication extends Model
{
    protected $fillable = ['trade_name', 'generic_name', 'category', 'description'];

    // العلاقة مع المرضى الذين يستخدمون هذا الدواء
    public function patientAssignments()
    {
        return $this->hasMany(PatientMedication::class);
    }
}
