<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Comorbidity;
use Inertia\Inertia;
use Illuminate\Http\Request;

class PatientComorbidityController extends Controller
{
    public function edit(User $patient)
    {
        return Inertia::render('Doctor/Patients/Comorbidities', [
            'patient' => $patient->only('id', 'name'),
            'comorbidities' => Comorbidity::all(['id', 'name']),
            'selected' => $patient->comorbidities()->pluck('comorbidities.id'),
        ]);
    }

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

        return redirect()
            ->route('doctor.patients.chemicals.create', $patient->id)
            ->with('success', 'Comorbidities updated successfully');
    }
}