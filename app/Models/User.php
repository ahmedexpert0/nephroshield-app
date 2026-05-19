<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
use Spatie\Permission\Traits\HasRoles;
use App\Models\PatientProfile;
use App\Models\DoctorProfile;
use App\Models\Comorbidity;
use App\Models\ClinicalRecord;
use App\Models\Chemical;
use App\Models\Medication;
use App\Models\Prediction;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasRoles;
    use HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type', // admin | doctor | patient
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    
    

    public function doctorProfile()
    {
        return $this->hasOne('App\Models\DoctorProfile');
    }
    public function patientProfile()
    {
        return $this->hasOne('App\Models\PatientProfile');
    }

    /*public function patient()
    {
        return $this->hasOne(Patient::class);
    }*/

    
    public function doctors()
{
    return $this->belongsToMany(
        User::class,
        'doctor_patient',
        'patient_id',
        'doctor_id'
    )->withPivot('id', 'created_at', 'updated_at');
}
    public function patients()
{
    return $this->belongsToMany(
        User::class,
        'doctor_patient',
        'doctor_id',
        'patient_id'
    )->withPivot('id', 'created_at', 'updated_at');
}

   

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }
    public function isPatient()
    {
        return $this->hasRole('patient');
    }

    public function isDoctor()
    {
        return $this->hasRole('doctor');
    }

    public function comorbidities()
    {
        return $this->belongsToMany(
            Comorbidity::class,
            'user_comorbidities'
        )->withPivot('diagnosed_at')->withTimestamps();
    }
    public function clinicalRecords()
    {
        return $this->hasMany(ClinicalRecord::class);
    }
    
    public function chemicals()
    {
        return $this->hasMany(Chemical::class);
    }

    public function medications()
    {
        return $this->hasMany(Medication::class);
    }

    public function symptomRecords() {
        return $this->hasMany(SymptomRecord::class);
    }
    
    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
    public function patientMedications()
    {
        return $this->hasMany(PatientMedication::class);
    }

    public function adherenceLogs()
    {
        return $this->hasMany(MedicationAdherenceLog::class);
    }


}


