<?php

namespace App\Http\Controllers\Doctor;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\ClinicalRecord;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        $doctor = Auth::user();
        
        // Get ALL patients under this doctor (not just those with records)
        $allPatients = $doctor->patients()->with('clinicalRecords')->get();
        
        $totalPatients = $allPatients->count(); // This will count ALL 20 patients
        
        $criticalPatients = 0;
        $highRiskPatients = 0;
        $moderateRiskPatients = 0;
        $lowRiskPatients = 0;
        $pendingAssessment = 0;
        
        $stageDistribution = [
            'Stage 1' => 0,
            'Stage 2' => 0,
            'Stage 3a' => 0,
            'Stage 3b' => 0,
            'Stage 4' => 0,
            'Stage 5' => 0,
            'No Data' => 0
        ];
        
        $recentPatients = [];
        
        foreach ($allPatients as $patient) {
            $latestRecord = $patient->clinicalRecords->sortByDesc('recorded_at')->first();
            $egfr = $latestRecord?->egfr;
            
            // Determine stage and risk
            if (!$egfr || !$latestRecord) {
                $pendingAssessment++;
                $stageDistribution['No Data']++;
                $riskLevel = 'Pending';
                $stage = 'Not staged';
            } else {
                if ($egfr >= 90) {
                    $stage = 'Stage 1';
                    $lowRiskPatients++;
                    $riskLevel = 'Low Risk';
                } elseif ($egfr >= 60) {
                    $stage = 'Stage 2';
                    $lowRiskPatients++;
                    $riskLevel = 'Mild Risk';
                } elseif ($egfr >= 45) {
                    $stage = 'Stage 3a';
                    $moderateRiskPatients++;
                    $riskLevel = 'Moderate Risk';
                } elseif ($egfr >= 30) {
                    $stage = 'Stage 3b';
                    $highRiskPatients++;
                    $riskLevel = 'High Risk';
                } elseif ($egfr >= 15) {
                    $stage = 'Stage 4';
                    $criticalPatients++;
                    $riskLevel = 'Severe Risk';
                } else {
                    $stage = 'Stage 5';
                    $criticalPatients++;
                    $riskLevel = 'Critical Risk';
                }
                $stageDistribution[$stage]++;
            }
            
            $recentPatients[] = [
                'id' => $patient->id,
                'name' => $patient->name,
                'email' => $patient->email,
                'latest_egfr' => $egfr,
                'ckd_stage' => $stage ?? 'Not staged',
                'risk_level' => $riskLevel ?? 'Pending',
                'last_visit' => $latestRecord?->recorded_at
            ];
        }
        
        // Calculate eGFR trend over last 6 months (only for patients with records)
        $avgEgfrTrend = [];
        $patientsWithRecords = $allPatients->filter(function($patient) {
            return $patient->clinicalRecords->count() > 0;
        });
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M');
            
            $avgEgfr = ClinicalRecord::whereIn('user_id', $patientsWithRecords->pluck('id'))
                ->whereYear('recorded_at', $month->year)
                ->whereMonth('recorded_at', $month->month)
                ->avg('egfr');
            
            $avgEgfrTrend[] = [
                'month' => $monthName,
                'value' => round($avgEgfr ?? 0, 1)
            ];
        }
        
        return Inertia::render('Doctor/Dashboard', [
            'stats' => [
                'totalPatients' => $totalPatients,
                'criticalPatients' => $criticalPatients,
                'highRiskPatients' => $highRiskPatients,
                'moderateRiskPatients' => $moderateRiskPatients,
                'lowRiskPatients' => $lowRiskPatients,
                'pendingAssessment' => $pendingAssessment,
                'stageDistribution' => $stageDistribution,
                'avgEgfrTrend' => $avgEgfrTrend
            ],
            'recentPatients' => array_slice($recentPatients, 0, 10),
            'title' => 'Doctor Dashboard'
        ]);
    }
}