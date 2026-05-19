<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    /**
     * List all patients
     */
    public function index()
    {
        $patients = User::where('type', 'patient')->get();

        return response()->json([
            'success' => true,
            'data' => $patients
        ]);
    }

    /**
     * Show data for creating a new patient
     */
    

    /**
     * Store a new patient
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);
        $password = $validated['password'] ?? Str::random(12); // generate strong random password if not provided


        $patient = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($password), // default password, could be improved
            'type' => 'patient',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully',
            'data' => $patient
        ]);
    }

    /**
     * Show a specific patient
     */
    public function show(User $patient)
    {
        return response()->json([
            'success' => true,
            'data' => $patient
        ]);
    }

    /**
     * Show data for editing a patient
     */
    

    /**
     * Update a patient
     */
    public function update(Request $request, User $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patient->id,
        ]);

        $patient->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully',
            'data' => $patient
        ]);
    }

    /**
     * Delete a patient
     */
    public function destroy(User $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully'
        ]);
    }
}