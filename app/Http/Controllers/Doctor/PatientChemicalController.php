<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Chemical;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PatientChemicalController extends Controller
{
    public function create(User $patient)
    {
        return Inertia::render('Doctor/Patients/Chemicals/Create', [
            'patient' => $patient->only('id', 'name'),
        ]);
    }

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

        $patient->chemicals()->create($data);

        return redirect()
            ->route('patients.medications.create', $patient->id)
            ->with('success', 'Chemicals saved');
    }
}