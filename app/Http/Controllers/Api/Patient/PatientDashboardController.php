<?php

namespace App\Http\Controllers\Api\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PatientDashboardController extends Controller
{
    /**
     * Return patient dashboard data (latest clinical records, CKD stage, comorbidities, etc.)
     */
    public function index()
    {
        $user = Auth::user();

        $records = $user->clinicalRecords()
            ->latest('recorded_at')
            ->take(2)
            ->get();

        $latest = $records->first();
        $previous = $records->skip(1)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'latest' => $latest,
                'previous' => $previous,
                'ckdStage' => $this->ckdStage($latest?->egfr),
                'comorbidities' => $user->comorbidities()->pluck('name'),
                'medicationsCount' => $user->medications()->count(),
                'ckdExplainer' => $this->getCKDExplainer($latest?->egfr),
            ]
        ]);
    }

    /**
     * Show detailed profile for patient (or selected patient if doctor)
     */
    public function show(User $patient = null)
    {
        $authContext = Auth::user();
        $user = $patient ?? $authContext;

        // Load all related data
        $user->load(['clinicalRecords', 'comorbidities', 'chemicals', 'medications', 'symptomRecords']);

        $isDoctor = $authContext->type === 'doctor';

        return response()->json([
            'success' => true,
            'data' => [
                'patientData' => [
                    'info' => $user->only('id', 'name', 'email', 'type'),
                    'records' => $user->clinicalRecords,
                    'comorbidities' => $user->comorbidities,
                    'medications' => $user->medications,
                    'chemicals' => $user->chemicals,
                    'symptoms' => $isDoctor ? $user->symptomRecords()->latest('recorded_at')->get() : [],
                ],
                'can' => [
                    'edit' => $isDoctor,
                    'viewSymptoms' => $isDoctor
                ]
            ]
        ]);
    }

    /**
     * Calculate CKD stage from eGFR value
     */
    private function ckdStage(?float $egfr): ?string
    {
        if ($egfr === null) return null;

        return match (true) {
            $egfr >= 90 => 'Stage 1',
            $egfr >= 60 => 'Stage 2',
            $egfr >= 45 => 'Stage 3a',
            $egfr >= 30 => 'Stage 3b',
            $egfr >= 15 => 'Stage 4',
            default     => 'Stage 5',
        };
    }

    /**
     * Return CKD explanation details based on eGFR
     */
    private function getCKDExplainer(?float $egfr): array
    {
        if ($egfr === null) {
            return ['message' => 'Please enter your laboratory results to see the analysis.'];
        }

        return match (true) {
            $egfr >= 90 => [
                'stage' => 'Stage 1',
                'meaning' => 'Normal or high kidney function, but there are signs of kidney damage.',
                'diet' => 'Healthy balanced diet, low salt, stay hydrated.',
                'action' => 'Control blood pressure and monitor blood sugar.',
                'color' => 'text-green-600',
                'bg' => 'bg-green-50',
            ],
            $egfr >= 60 => [
                'stage' => 'Stage 2',
                'meaning' => 'Mildly decreased kidney function.',
                'diet' => 'Limit processed foods and monitor protein intake.',
                'action' => 'Regular check-ups every 6-12 months.',
                'color' => 'text-emerald-500',
                'bg' => 'bg-emerald-50',
            ],
            $egfr >= 45 => [
                'stage' => 'Stage 3a',
                'meaning' => 'Mild to moderate loss of kidney function.',
                'diet' => 'Start monitoring phosphorus and potassium levels.',
                'action' => 'See a Nephrologist (Kidney Specialist) soon.',
                'color' => 'text-yellow-600',
                'bg' => 'bg-yellow-50',
            ],
            $egfr >= 30 => [
                'stage' => 'Stage 3b',
                'meaning' => 'Moderate to severe loss of kidney function.',
                'diet' => 'Strict low-salt diet, controlled protein.',
                'action' => 'Urgent consultation with a Nephrologist.',
                'color' => 'text-orange-600',
                'bg' => 'bg-orange-50',
            ],
            $egfr >= 15 => [
                'stage' => 'Stage 4',
                'meaning' => 'Severe loss of kidney function.',
                'diet' => 'Specific renal diet (Low Potassium, Phosphorus, Protein).',
                'action' => 'Discuss dialysis or transplant options with your doctor.',
                'color' => 'text-red-600',
                'bg' => 'bg-red-50',
            ],
            default => [
                'stage' => 'Stage 5',
                'meaning' => 'Kidney Failure (End-stage renal disease).',
                'diet' => 'Strict renal diet as prescribed by a clinical dietitian.',
                'action' => 'Requires Dialysis or Kidney Transplant.',
                'color' => 'text-red-800',
                'bg' => 'bg-red-100',
            ],
        };
    }
}