<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Prediction;
use App\Models\ClinicalRecord;



class CkdAssessmentController extends Controller
{
    public function show(Request $request, $patientId = null)
{
    $patients = [];
    $defaultValues = [];
    
    if (auth()->user()->type === 'doctor') {
        $patients = User::where('type', 'patient')
            ->with('patientProfile')
            ->get();
    }
    
    $selectedPatient = null;
    if ($patientId) {
        $selectedPatient = User::with('patientProfile')->find($patientId);
        
        if ($selectedPatient && $selectedPatient->patientProfile) {
            $profile = $selectedPatient->patientProfile;
            $defaultValues = [
                'height_cm' => $profile->height_cm,
                'RIDAGEYR' => $profile->age,
                'sex_male' => $profile->sex_male,
                'BPQ020' => $profile->bpq020 ?? 2,
                'DIQ010' => $profile->diq010 ?? 2,
                'has_diabetes_med' => $profile->has_diabetes_med ? 1 : 0,
                'has_nsaid' => $profile->has_nsaid ? 1 : 0,
                'has_ace_arb' => $profile->has_ace_arb ? 1 : 0,
                'total_medications' => $profile->total_medications ?? 0,
                'BMXBMI' => $profile->bmi,
            ];
        }
    }
    
    // FIX: Get the prediction result from session
    $predictionResult = session('prediction_result');
    
    return Inertia::render('ClinicalRecords/Create', [
        'patients' => $patients,
        'patient' => $selectedPatient,
        'defaultValues' => $defaultValues,
        'predictionResult' => $predictionResult, // Pass directly
        'flash' => ['prediction_result' => $predictionResult] // Also pass in flash format
    ]);
}

    public function predict(Request $request, $patientId = null)
{
    $validated = $request->validate([
        'height_cm' => 'required|numeric',
        'recorded_at' => 'required|date',
        'patientData' => 'required|array',
    ]);

    try {
        // Prepare data for API
        $apiData = [
            'height_cm' => (float) $validated['height_cm'],
            'data' => []
        ];
        
        // Convert all form data to proper types
        foreach ($validated['patientData'] as $key => $value) {
            $apiData['data'][$key] = is_numeric($value) ? (float) $value : $value;
        }

        // Call AI API
        $response = Http::timeout(120)
            ->retry(2, 3000)
            ->post(env('PYTHON_API_URL') . '/predict', $apiData);

        if ($response->successful()) {
            $predictionResult = $response->json();
            
            // CRITICAL: Store in session and also return as JSON for debugging
            session()->flash('prediction_result', $predictionResult);
            
            // Debug log
            \Log::info('Prediction result:', $predictionResult);
            
            // Return redirect with flash data
            return redirect()->back()->with('prediction_result', $predictionResult);
        }
        
        return redirect()->back()->withErrors(['api' => 'API Error: ' . ($response->json()['detail'] ?? 'Unknown error')]);
        
    } catch (\Exception $e) {
        \Log::error('Prediction Error: ' . $e->getMessage());
        return redirect()->back()->withErrors(['api' => 'Error: ' . $e->getMessage()]);
    }
}
public function fullReport(Request $request, $patientId = null)
{
    // Redirect to the existing prediction report route
    
        
        // For doctor role, redirect to doctor prediction
        
    return Inertia::render('Patient/FullReport');
    
   
}
}