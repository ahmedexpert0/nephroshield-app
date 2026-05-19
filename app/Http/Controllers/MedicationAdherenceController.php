<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KidneyMedication;
use App\Models\PatientMedication;
use App\Models\MedicationAdherenceLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;


class MedicationAdherenceController extends Controller
{
    /**
     * 1. واجهة الطبيب: لاختيار الأدوية للمريض
     */
    public function manageForDoctor(User $patient)
    {
        return Inertia::render('Doctor/ManageMedications', [
            'patient' => $patient->only('id', 'name'),
            'allMeds' => KidneyMedication::all(), // القائمة الجزائرية الشاملة
            'currentMeds' => $patient->patientMedications()->with('drugInfo')->get()
        ]);
    }

    /**
     * حفظ خيارات الطبيب
     */
    public function storeAssignedMeds(Request $request, User $patient)
    {
        $validated = $request->validate([
            'medication_ids' => 'required|array',
            'medication_ids.*' => 'exists:kidney_medications,id'
        ]);

        // التعديل هنا لضمان إيقاف الأدوية من نفس الجدول الصحيح
        $patient->patientMedications()->update(['is_active' => false]);

        foreach ($validated['medication_ids'] as $medId) {
            PatientMedication::updateOrCreate(
                ['user_id' => $patient->id, 'kidney_medication_id' => $medId],
                ['is_active' => true]
            );
        }

        return back()->with('success', 'Medication list updated.');
    }

    /**
     * 2. واجهة المريض: تسجيل الالتزام اليومي
     */
    public function showDailyLog()
    {
        $user = Auth::user();
        
        return Inertia::render('Patient/DailyLog', [
            'assignedMeds' => $user->patientMedications()->with('drugInfo')->where('is_active', true)->get(),
            'todayLogs' => $user->adherenceLogs()->whereDate('log_date', now()->toDateString())->get()
        ]);
    }
    public function logDaily(Request $request)
    {
        $request->validate([
            'patient_medication_id' => 'required|exists:patient_medications,id',
            'status' => 'required|in:taken,skipped',
            'log_date' => 'required|date'
        ]);

        MedicationAdherenceLog::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'patient_medication_id' => $request->patient_medication_id,
                'log_date' => $request->log_date
            ],
            ['status' => $request->status]
        );

        return back();
    }

    /**
     * 3. محرك التحليل: هل التدهور بسبب الدواء؟
     */
    // MedicationAdherenceController.php

    public function getAdherenceInsight(User $patient)
    {
        try {
            // تأكد من استخدام العلاقة الصحيحة: patientMedications
            $activeMedsCount = $patient->patientMedications()->where('is_active', true)->count();
            $totalExpectedLogs = $activeMedsCount * 14;

            $totalTaken = MedicationAdherenceLog::where('user_id', $patient->id)
                ->where('status', 'taken')
                ->where('log_date', '>=', now()->subDays(14))
                ->count();

            $adherenceRate = ($totalExpectedLogs > 0) ? ($totalTaken / $totalExpectedLogs) * 100 : 100;

            // جلب السجلات الطبية (ClinicalRecords)
            $records = $patient->clinicalRecords()->orderBy('recorded_at', 'desc')->take(2)->get();

            $declineDetected = false;
            $lastEgfr = 'N/A';

            if ($records->count() >= 1) {
                $lastEgfr = $records[0]->egfr;
            }

            if ($records->count() === 2) {
                // انتبه: تأكد أن اسم العمود في الجدول هو egfr
                if ($records[0]->egfr < $records[1]->egfr) {
                    $declineDetected = true;
                }
            }

            $isRisk = ($adherenceRate < 75 && $declineDetected);

            return response()->json([
                'adherence_rate' => round($adherenceRate) . '%',
                'is_decline_consistent' => $isRisk,
                'risk_level' => $isRisk ? 'High Risk' : ($adherenceRate < 75 ? 'Moderate' : 'Low'),
                'message' => $isRisk 
                    ? "⚠️ Warning: Decline in kidney function correlated with low adherence."
                    : "Adherence patterns look stable.",
                'last_egfr' => $lastEgfr
            ]);

        } catch (\Exception $e) {
            // هذا سيطبع لك الخطأ الحقيقي في ملف laravel.log
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
