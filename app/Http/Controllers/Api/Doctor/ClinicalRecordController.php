<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ClinicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class ClinicalRecordController extends Controller
{
    /**
     * List all clinical records
     */
    public function index()
    {
        $records = ClinicalRecord::with('user')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $records
        ]);
    }

    /**
     * Show data for creating a new record
     */
    

    /**
     * Store a new clinical record
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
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
            'recorded_at' => 'required|date',
        ]);

        $record = ClinicalRecord::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Record created successfully',
            'data' => $record
        ]);
    }

    /**
     * Show data for editing a clinical record
     */
    

    /**
     * Update a clinical record
     */
    public function update(Request $request, ClinicalRecord $clinicalRecord)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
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
            'recorded_at' => 'required|date',
        ]);

        $clinicalRecord->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Record updated successfully',
            'data' => $clinicalRecord
        ]);
    }

    /**
     * Delete a clinical record
     */
    public function destroy(ClinicalRecord $clinicalRecord)
    {
        $clinicalRecord->delete();

        return response()->json([
            'success' => true,
            'message' => 'Record deleted successfully'
        ]);
    }
}