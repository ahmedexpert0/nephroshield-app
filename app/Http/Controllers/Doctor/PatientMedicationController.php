<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Inertia\Inertia;

class PatientMedicationController extends Controller
{
    public function create(User $patient)
    {
        return Inertia::render('Doctor/Patients/Medications/Create', [
            'patient' => $patient->only('id', 'name'),
        ]);
    }

    public function store(Request $request, User $patient)
    {
        $data = $request->validate([
            'has_diabetes_medication' => 'nullable|boolean',
            'has_cardio_medication' => 'nullable|boolean',
            'has_diuretic' => 'nullable|boolean',
            'total_medications' => 'nullable|integer',
        ]);

        $patient->medications()->create($data);

        return redirect()
            ->route('doctor.patients.index')
            ->with('success', 'Medications saved');
    }
}
