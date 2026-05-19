<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class PatientMedicationController extends Controller
{
    /**
     * Show data for assigning medications to a patient
     */
    

    /**
     * Store medications for a patient
     */
    public function store(Request $request, User $patient)
    {
        $validated = $request->validate([
            'has_diabetes_medication' => 'nullable|boolean',
            'has_cardio_medication' => 'nullable|boolean',
            'has_diuretic' => 'nullable|boolean',
            'total_medications' => 'nullable|integer|min:0',
        ]);

        $medication = $patient->medications()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Medications saved successfully',
            'data' => $medication
        ]);
    }
}