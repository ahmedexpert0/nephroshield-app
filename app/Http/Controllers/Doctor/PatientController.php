<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = User::where('type', 'patient')
            ->with(['clinicalRecords' => function($query) {
                $query->orderBy('recorded_at', 'desc');
            }])
            ->get();

        return Inertia::render('Doctor/Patients/Index', [
            'patients' => $patients,
        ]);
    }

    public function create()
    {
        return inertia('Doctor/CreatePatient');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Account validation
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            
            // Static fields validation
            'gender' => 'required|in:male,female',
            'birth_year' => 'required|integer|min:1900|max:' . date('Y'),
            'height_cm' => 'required|numeric|min:50|max:250',  // New validation
            'weight_kg' => 'required|numeric|min:10|max:300',   // New validation
            'bpq020' => 'required|in:1,2',
            'diq010' => 'required|in:1,2,3',
            'has_diabetes_med' => 'boolean',
            'has_nsaid' => 'boolean',
            'has_ace_arb' => 'boolean',
            'total_medications' => 'integer|min:0',
        ]);
        
        DB::transaction(function () use ($validated) {
            // Create user account
            $patient = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'type' => 'patient',
            ]);
            
            // Assign role
            $patient->assignRole('patient');
            
            // Create patient profile with static fields including height and weight
            PatientProfile::create([
                'user_id' => $patient->id,
                'gender' => $validated['gender'],
                'birth_year' => $validated['birth_year'],
                'height_cm' => $validated['height_cm'],
                'weight_kg' => $validated['weight_kg'],
                'bpq020' => $validated['bpq020'],
                'diq010' => $validated['diq010'],
                'has_diabetes_med' => $validated['has_diabetes_med'] ?? false,
                'has_nsaid' => $validated['has_nsaid'] ?? false,
                'has_ace_arb' => $validated['has_ace_arb'] ?? false,
                'total_medications' => $validated['total_medications'] ?? 0,
            ]);
            
            // Attach doctor to patient
            $patient->doctors()->attach(auth()->id());
        });
        
        return redirect()->route('doctor.patients.index')
            ->with('success', 'Patient account created successfully!');
    }

    // Helper method to prepare patient data for AI model
    public function getPatientDataForAI(PatientProfile $patient)
    {
        return [
            'RIDAGEYR' => $patient->age,
            'sex_male' => $patient->sex_male,
            'height_cm' => $patient->height_cm,      // Added height
            'weight_kg' => $patient->weight_kg,      // Added weight
            'bmi' => $patient->bmi,                  // Calculated BMI
            'BPQ020' => $patient->bpq020,
            'DIQ010' => $patient->diq010,
            'has_diabetes_med' => $patient->has_diabetes_med ? 1 : 0,
            'has_nsaid' => $patient->has_nsaid ? 1 : 0,
            'has_ace_arb' => $patient->has_ace_arb ? 1 : 0,
            'total_medications' => $patient->total_medications,
        ];
    }

    public function show(User $patient)
    {
        return Inertia::render('Doctor/Patients/Show', [
            'patient' => $patient,
        ]);
    }

    public function edit(User $patient)
    {
        // Ensure the patient belongs to the current doctor
        $patient->load('patientProfile');
        
        return Inertia::render('Doctor/Edit', [
            'patient' => $patient
        ]);
    }

    public function update(Request $request, User $patient)
{
    $validated = $request->validate([
        // Account credentials
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $patient->id,
        
        // Static patient fields (including height and weight)
        'gender' => 'required|in:male,female',
        'birth_year' => 'required|integer|min:1900|max:' . date('Y'),
        'height_cm' => 'nullable|numeric|min:50|max:250',
        'weight_kg' => 'nullable|numeric|min:10|max:300',
        'bpq020' => 'required|in:1,2',
        'diq010' => 'required|in:1,2,3',
        'has_diabetes_med' => 'boolean',
        'has_nsaid' => 'boolean',
        'has_ace_arb' => 'boolean',
        'total_medications' => 'integer|min:0',
    ]);

    DB::transaction(function () use ($validated, $patient) {
        // Update user account
        $patient->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update patient profile with all fields including height and weight
        $patient->patientProfile()->updateOrCreate(
            ['user_id' => $patient->id],
            [
                'gender' => $validated['gender'],
                'birth_year' => $validated['birth_year'],
                'height_cm' => $validated['height_cm'] ?? null,
                'weight_kg' => $validated['weight_kg'] ?? null,
                'bpq020' => $validated['bpq020'],
                'diq010' => $validated['diq010'],
                'has_diabetes_med' => $validated['has_diabetes_med'] ?? false,
                'has_nsaid' => $validated['has_nsaid'] ?? false,
                'has_ace_arb' => $validated['has_ace_arb'] ?? false,
                'total_medications' => $validated['total_medications'] ?? 0,
            ]
        );
    });

    return redirect()->route('doctor.patients.index')
        ->with('success', 'Patient updated successfully!');
}
    public function destroy(User $patient)
    {
        $patient->delete();

        return redirect()->route('doctor.patients.index');
    }
}