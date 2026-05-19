<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PatientChemicalController extends Controller
{
    /**
     * Show patient info for creating chemical record
     */
    public function create(User $patient)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'patient' => $patient->only('id', 'name'),
            ],
        ]);
    }

    /**
     * Store a new chemical record for the patient
     */
    public function store(Request $request, User $patient)
    {
        $data = $request->validate([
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

        $chemical = $patient->chemicals()->create($data);

        return response()->json([
            'success' => true,
            'message' => 'Chemicals saved successfully',
            'data' => $chemical,
        ]);
    }
}