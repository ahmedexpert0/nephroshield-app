<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ClinicalRecord;
use App\Models\Comorbidity;
use App\Models\Medication;
use App\Models\Chemical;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientManagementController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get all patients assigned to the doctor
     * GET /api/doctor/patients
     */
    public function index(Request $request)
    {
        $doctor = $request->user();
        
        // Get all patients assigned to this doctor
        $patients = $doctor->patients()
            ->with(['patientProfile', 'clinicalRecords' => function($q) {
                $q->latest('recorded_at')->limit(1);
            }])
            ->paginate($request->get('per_page', 15));
        
        return $this->success($patients);
    }

    /**
     * Add a new patient to doctor (create patient and assign)
     * POST /api/doctor/patients
     */
    public function store(Request $request)
    {
        $doctor = $request->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            // Patient profile fields
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'smoking_status' => 'nullable|string|in:never,former,current',
            'physical_activity_level' => 'nullable|string|in:sedentary,light,moderate,active',
            'age' => 'nullable|integer',
        ]);

        DB::beginTransaction();
        
        try {
            // Create the patient user
            $patient = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 'patient',
            ]);
            
            // Assign patient role
            $patient->assignRole('patient');
            
            // Create patient profile if data provided
            if ($request->has('weight') || $request->has('height') || $request->has('smoking_status')) {
                $patient->patientProfile()->create([
                    'weight' => $request->weight,
                    'height' => $request->height,
                    'smoking_status' => $request->smoking_status,
                    'physical_activity_level' => $request->physical_activity_level,
                    'age' => $request->age,
                    'gender' => $request->gender,
                ]);
            }
            
            // Assign patient to doctor (create relationship in doctor_patient table)
            $doctor->patients()->attach($patient->id);
            
            DB::commit();
            
            return $this->created([
                'patient' => $patient->load('patientProfile'),
                'doctor_id' => $doctor->id,
            ], 'Patient created and assigned successfully');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Failed to create patient: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get specific patient details
     * GET /api/doctor/patients/{id}
     */
    public function show(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()
            ->with([
                'patientProfile',
                'clinicalRecords' => function($q) {
                    $q->latest('recorded_at');
                },
                'comorbidities',
                'medications',
                'chemicals',
                'symptomRecords' => function($q) {
                    $q->latest('recorded_at')->limit(10);
                }
            ])
            ->where('users.id', $id)
            ->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        return $this->success($patient);
    }

    /**
     * Update patient information
     * PUT /api/doctor/patients/{id}
     */
    public function update(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
        ]);
        
        // Update user data
        $patient->update($request->only(['name', 'email']));
        
        // Update or create patient profile
        if ($request->hasAny(['weight', 'height', 'smoking_status', 'physical_activity_level', 'age', 'gender'])) {
            $profileData = $request->only([
                'weight', 'height', 'smoking_status', 
                'physical_activity_level', 'age', 'gender'
            ]);
            
            if ($patient->patientProfile) {
                $patient->patientProfile->update($profileData);
            } else {
                $patient->patientProfile()->create($profileData);
            }
        }
        
        return $this->updated($patient->load('patientProfile'), 'Patient updated successfully');
    }

    /**
     * Remove patient from doctor (soft remove relationship)
     * DELETE /api/doctor/patients/{id}
     */
    public function destroy(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        // Detach patient from doctor (remove relationship only, don't delete patient)
        $doctor->patients()->detach($id);
        
        return $this->deleted('Patient removed from your list successfully');
    }

    /**
     * Get patient's clinical records
     * GET /api/doctor/patients/{id}/clinical-records
     */
    public function getClinicalRecords(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $records = $patient->clinicalRecords()
            ->latest('recorded_at')
            ->paginate($request->get('per_page', 20));
        
        return $this->success($records);
    }

    /**
     * Add clinical record for patient
     * POST /api/doctor/patients/{id}/clinical-records
     * 
     * Based on ClinicalRecord model fields:
     * - egfr, creatinine, urea, albumin
     * - systolic_bp, diastolic_bp
     * - cholesterol, triglycerides, hemoglobin, glycohemoglobin
     * - uric_acid, waist_circumference
     */
    public function addClinicalRecord(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $request->validate([
            'egfr' => 'nullable|numeric',
            'creatinine' => 'nullable|numeric',
            'urea' => 'nullable|numeric',
            'albumin' => 'nullable|numeric',
            'systolic_bp' => 'nullable|integer',
            'diastolic_bp' => 'nullable|integer',
            'cholesterol' => 'nullable|numeric',
            'triglycerides' => 'nullable|numeric',
            'hemoglobin' => 'nullable|numeric',
            'glycohemoglobin' => 'nullable|numeric',
            'uric_acid' => 'nullable|numeric',
            'waist_circumference' => 'nullable|numeric',
            'recorded_at' => 'nullable|date',
        ]);
        
        $record = $patient->clinicalRecords()->create([
            'user_id' => $patient->id,
            'egfr' => $request->egfr,
            'creatinine' => $request->creatinine,
            'urea' => $request->urea,
            'albumin' => $request->albumin,
            'systolic_bp' => $request->systolic_bp,
            'diastolic_bp' => $request->diastolic_bp,
            'cholesterol' => $request->cholesterol,
            'triglycerides' => $request->triglycerides,
            'hemoglobin' => $request->hemoglobin,
            'glycohemoglobin' => $request->glycohemoglobin,
            'uric_acid' => $request->uric_acid,
            'waist_circumference' => $request->waist_circumference,
            'recorded_at' => $request->recorded_at ?? now(),
        ]);
        
        return $this->created($record, 'Clinical record added successfully');
    }

    /**
     * Get patient's comorbidities
     * GET /api/doctor/patients/{id}/comorbidities
     */
    public function getComorbidities(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $comorbidities = $patient->comorbidities()->get();
        
        return $this->success($comorbidities);
    }

    /**
     * Add comorbidity to patient
     * POST /api/doctor/patients/{id}/comorbidities
     */
    public function addComorbidity(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $request->validate([
            'comorbidity_id' => 'required|exists:comorbidities,id',
            'diagnosed_at' => 'nullable|date',
        ]);
        
        // Check if already exists
        if ($patient->comorbidities()->where('comorbidity_id', $request->comorbidity_id)->exists()) {
            return $this->error('This comorbidity is already assigned to the patient', 400);
        }
        
        $patient->comorbidities()->attach($request->comorbidity_id, [
            'diagnosed_at' => $request->diagnosed_at ?? now(),
        ]);
        
        return $this->created(null, 'Comorbidity added successfully');
    }

    /**
     * Remove comorbidity from patient
     * DELETE /api/doctor/patients/{id}/comorbidities/{comorbidityId}
     */
    public function removeComorbidity(Request $request, $id, $comorbidityId)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $patient->comorbidities()->detach($comorbidityId);
        
        return $this->deleted('Comorbidity removed successfully');
    }

    /**
     * Get patient's medications
     * GET /api/doctor/patients/{id}/medications
     * 
     * Based on Medication model fields:
     * - has_diabetes_medication (boolean)
     * - has_cardio_medication (boolean)
     * - has_diuretic (boolean)
     * - total_medications (integer)
     */
    public function getMedications(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $medications = $patient->medications()
            ->latest('id')
            ->paginate($request->get('per_page', 20));
        
        return $this->success($medications);
    }

    /**
     * Prescribe/update medication information for patient
     * POST /api/doctor/patients/{id}/medications
     * 
     * Based on Medication model fields
     */
    public function prescribeMedication(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $request->validate([
            'has_diabetes_medication' => 'nullable|boolean',
            'has_cardio_medication' => 'nullable|boolean',
            'has_diuretic' => 'nullable|boolean',
            'total_medications' => 'nullable|integer|min:0',
        ]);
        
        $medication = $patient->medications()->create([
            'user_id' => $patient->id,
            'has_diabetes_medication' => $request->has_diabetes_medication ?? false,
            'has_cardio_medication' => $request->has_cardio_medication ?? false,
            'has_diuretic' => $request->has_diuretic ?? false,
            'total_medications' => $request->total_medications ?? 0,
        ]);
        
        return $this->created($medication, 'Medication record created successfully');
    }

    /**
     * Update medication record
     * PUT /api/doctor/patients/{id}/medications/{medicationId}
     */
    public function updateMedication(Request $request, $id, $medicationId)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $medication = $patient->medications()->where('id', $medicationId)->first();
        
        if (!$medication) {
            return $this->notFound('Medication record not found');
        }
        
        $request->validate([
            'has_diabetes_medication' => 'nullable|boolean',
            'has_cardio_medication' => 'nullable|boolean',
            'has_diuretic' => 'nullable|boolean',
            'total_medications' => 'nullable|integer|min:0',
        ]);
        
        $medication->update($request->only([
            'has_diabetes_medication',
            'has_cardio_medication',
            'has_diuretic',
            'total_medications'
        ]));
        
        return $this->updated($medication, 'Medication record updated successfully');
    }

    /**
     * Get patient's chemicals (lab results)
     * GET /api/doctor/patients/{id}/chemicals
     * 
     * Based on Chemical model fields:
     * - total_mercury, lutein_zeaxanthin, urinary_cadmium, lycopene
     * - vitamin_e, sodium, blood_lead, blood_cadmium, blood_selenium
     * - vitamin_d, blood_cobalt, vitamin_a, silicon
     */
    public function getChemicals(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $chemicals = $patient->chemicals()
            ->latest('id')
            ->paginate($request->get('per_page', 20));
        
        return $this->success($chemicals);
    }

    /**
     * Add chemical/lab result for patient
     * POST /api/doctor/patients/{id}/chemicals
     * 
     * Based on Chemical model fields
     */
    public function addChemical(Request $request, $id)
    {
        $doctor = $request->user();
        
        // Check if patient belongs to this doctor
        $patient = $doctor->patients()->where('users.id', $id)->first();
        
        if (!$patient) {
            return $this->notFound('Patient not found or not assigned to you');
        }
        
        $request->validate([
            'total_mercury' => 'nullable|numeric',
            'lutein_zeaxanthin' => 'nullable|numeric',
            'urinary_cadmium' => 'nullable|numeric',
            'lycopene' => 'nullable|numeric',
            'vitamin_e' => 'nullable|numeric',
            'sodium' => 'nullable|numeric',
            'blood_lead' => 'nullable|numeric',
            'blood_cadmium' => 'nullable|numeric',
            'blood_selenium' => 'nullable|numeric',
            'vitamin_d' => 'nullable|numeric',
            'blood_cobalt' => 'nullable|numeric',
            'vitamin_a' => 'nullable|numeric',
            'silicon' => 'nullable|numeric',
        ]);
        
        $chemical = $patient->chemicals()->create([
            'user_id' => $patient->id,
            'total_mercury' => $request->total_mercury,
            'lutein_zeaxanthin' => $request->lutein_zeaxanthin,
            'urinary_cadmium' => $request->urinary_cadmium,
            'lycopene' => $request->lycopene,
            'vitamin_e' => $request->vitamin_e,
            'sodium' => $request->sodium,
            'blood_lead' => $request->blood_lead,
            'blood_cadmium' => $request->blood_cadmium,
            'blood_selenium' => $request->blood_selenium,
            'vitamin_d' => $request->vitamin_d,
            'blood_cobalt' => $request->blood_cobalt,
            'vitamin_a' => $request->vitamin_a,
            'silicon' => $request->silicon,
        ]);
        
        return $this->created($chemical, 'Lab result added successfully');
    }
    /**
 * Delete clinical record
 * DELETE /api/doctor/patients/{id}/clinical-records/{recordId}
 */
public function deleteClinicalRecord(Request $request, $id, $recordId)
{
    $doctor = $request->user();
    
    // Check if patient belongs to this doctor
    $patient = $doctor->patients()->where('users.id', $id)->first();
    
    if (!$patient) {
        return $this->notFound('Patient not found or not assigned to you');
    }
    
    $record = $patient->clinicalRecords()->where('id', $recordId)->first();
    
    if (!$record) {
        return $this->notFound('Clinical record not found');
    }
    
    $record->delete();
    
    return $this->deleted('Clinical record deleted successfully');
}
}