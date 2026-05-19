<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KidneyMedication;
use App\Models\PatientMedication;
use App\Models\MedicationAdherenceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationAdherenceController extends Controller
{
    /**
     * 1. Doctor interface: Manage medications for a patient
     */
    public function manageForDoctor(User $patient)
    {
        $allMeds = KidneyMedication::all();
        $currentMeds = $patient->patientMedications()->with('drugInfo')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'patient' => $patient->only('id', 'name'),
                'all_medications' => $allMeds,
                'current_medications' => $currentMeds
            ]
        ]);
    }

    /**
     * Save doctor's selected medications
     */
    public function storeAssignedMeds(Request $request, User $patient)
    {
        $validated = $request->validate([
            'medication_ids' => 'required|array',
            'medication_ids.*' => 'exists:kidney_medications,id'
        ]);

        // Deactivate all current meds
        $patient->patientMedications()->update(['is_active' => false]);

        // Activate selected meds
        $updatedMeds = [];
        foreach ($validated['medication_ids'] as $medId) {
            $med = PatientMedication::updateOrCreate(
                ['user_id' => $patient->id, 'kidney_medication_id' => $medId],
                ['is_active' => true]
            );
            $updatedMeds[] = $med->load('drugInfo');
        }

        return response()->json([
            'success' => true,
            'message' => 'Medication list updated.',
            'data' => [
                'patient' => $patient->only('id', 'name'),
                'updated_medications' => $updatedMeds
            ]
        ]);
    }

    /**
     * 2. Patient interface: Show daily medication log
     */
    public function showDailyLog()
    {
        $user = Auth::user();
        $assignedMeds = $user->patientMedications()->with('drugInfo')->where('is_active', true)->get();
        $todayLogs = $user->adherenceLogs()->whereDate('log_date', now()->toDateString())->get();

        return response()->json([
            'success' => true,
            'data' => [
                'assigned_medications' => $assignedMeds,
                'today_logs' => $todayLogs
            ]
        ]);
    }

    /**
     * Log daily medication intake
     */
    public function logDaily(Request $request)
    {
        $validated = $request->validate([
            'patient_medication_id' => 'required|exists:patient_medications,id',
            'status' => 'required|in:taken,skipped',
            'log_date' => 'required|date'
        ]);

        $log = MedicationAdherenceLog::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'patient_medication_id' => $validated['patient_medication_id'],
                'log_date' => $validated['log_date']
            ],
            ['status' => $validated['status']]
        );

        $user = Auth::user();
        $assignedMeds = $user->patientMedications()->with('drugInfo')->where('is_active', true)->get();
        $todayLogs = $user->adherenceLogs()->whereDate('log_date', $validated['log_date'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Daily log updated.',
            'data' => [
                'updated_log' => $log,
                'assigned_medications' => $assignedMeds,
                'today_logs' => $todayLogs
            ]
        ]);
    }

    /**
     * 3. Analyze adherence: Is kidney decline due to medication?
     */
    public function getAdherenceInsight(User $patient)
    {
        try {
            $activeMedsCount = $patient->patientMedications()->where('is_active', true)->count();
            $totalExpectedLogs = $activeMedsCount * 14;

            $totalTaken = MedicationAdherenceLog::where('user_id', $patient->id)
                ->where('status', 'taken')
                ->where('log_date', '>=', now()->subDays(14))
                ->count();

            $adherenceRate = ($totalExpectedLogs > 0) ? ($totalTaken / $totalExpectedLogs) * 100 : 100;

            $records = $patient->clinicalRecords()->orderBy('recorded_at', 'desc')->take(2)->get();

            $declineDetected = false;
            $lastEgfr = $records->first()?->egfr ?? 'N/A';

            if ($records->count() === 2 && $records[0]->egfr < $records[1]->egfr) {
                $declineDetected = true;
            }

            $isRisk = ($adherenceRate < 75 && $declineDetected);

            return response()->json([
                'success' => true,
                'data' => [
                    'adherence_rate' => round($adherenceRate) . '%',
                    'is_decline_consistent' => $isRisk,
                    'risk_level' => $isRisk ? 'High Risk' : ($adherenceRate < 75 ? 'Moderate' : 'Low'),
                    'message' => $isRisk 
                        ? "⚠️ Warning: Decline in kidney function correlated with low adherence."
                        : "Adherence patterns look stable.",
                    'last_egfr' => $lastEgfr
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}