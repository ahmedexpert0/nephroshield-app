<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Comorbidity;
use Illuminate\Http\Request;

class PatientComorbidityController extends Controller
{
    /**
     * Get patient info and comorbidities list for editing
     */
    public function edit(User $patient)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'patient' => $patient->only('id', 'name'),
                'comorbidities' => Comorbidity::all(['id', 'name']),
                'selected' => $patient->comorbidities()->pluck('comorbidities.id'),
            ],
        ]);
    }

    /**
     * Update the patient's comorbidities
     */
    public function update(Request $request, User $patient)
    {
        $validated = $request->validate([
            'comorbidities' => ['nullable', 'array'],
            'comorbidities.*' => ['exists:comorbidities,id'],
        ]);

        $syncData = [];
        foreach ($validated['comorbidities'] ?? [] as $comorbidityId) {
            $syncData[$comorbidityId] = [
                'diagnosed_at' => now(),
            ];
        }

        $patient->comorbidities()->sync($syncData);

        return response()->json([
            'success' => true,
            'message' => 'Comorbidities updated successfully',
            'data' => $patient->comorbidities()->pluck('comorbidities.id'),
        ]);
    }
}