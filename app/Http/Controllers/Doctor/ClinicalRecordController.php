<?php

namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;

use App\Models\ClinicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ClinicalRecordController extends Controller
{
    // قائمة السجلات
    public function index()
    {
        $records = ClinicalRecord::with('user')->latest()->get();

        return Inertia::render('ClinicalRecords/Index', [
            'records' => $records
        ]);
    }

    // صفحة إضافة سجل جديد
    public function create()
    {
        $patients = User::role('patient')->select('id', 'name')->get();

        return Inertia::render('ClinicalRecords/Create', [
            'patients' => $patients
        ]);
    }

    // تخزين سجل جديد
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

        ClinicalRecord::create($data);

       return redirect()->route(
            'patients.comorbidities.edit',
            $data['user_id']
        );
    }

    // صفحة تعديل سجل
    public function edit(ClinicalRecord $clinicalRecord)
    {
        $patients = User::role('patient')->select('id', 'name')->get();

        return Inertia::render('ClinicalRecords/Edit', [
            'record' => $clinicalRecord,
            'patients' => $patients
        ]);
    }

    // تحديث السجل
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

        return redirect()->route('clinical-records.index')->with('success', 'Record updated successfully');
    }

    // حذف السجل
    public function destroy(ClinicalRecord $clinicalRecord)
    {
        $clinicalRecord->delete();

        return redirect()->route('clinical-records.index')->with('success', 'Record deleted successfully');
    }
}