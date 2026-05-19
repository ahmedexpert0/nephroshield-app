<?php

namespace App\Http\Controllers\Api\Patient;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ClinicalRecord;
use App\Models\SymptomRecord;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get patient dashboard data
     * GET /api/patient/dashboard
     */
    /**
 * Get patient dashboard data
 * GET /api/patient/dashboard
 */
public function index(Request $request)
{
    $user = $request->user();
    
    // Get latest clinical records
    $latestRecord = $user->clinicalRecords()->latest('recorded_at')->first();
    $previousRecord = $user->clinicalRecords()
        ->latest('recorded_at')
        ->skip(1)
        ->first();
    
    // Get CKD stage based on eGFR
    $ckdStage = $this->calculateCkdStage($latestRecord?->egfr);
    
    // Get statistics
    $stats = [
        'total_clinical_records' => $user->clinicalRecords()->count(),
        'total_medications' => $user->medications()->count(),
        'total_comorbidities' => $user->comorbidities()->count(),
        'total_symptoms_reported' => $user->symptomRecords()->count(),
        'recent_symptoms' => $user->symptomRecords()
            ->latest('recorded_at')
            ->limit(5)
            ->get(),
    ];
    
    // Get upcoming tasks (medications, appointments, etc.)
    $tasks = $this->getPatientTasks($user);
    
    // Get doctors - specify which columns to select to avoid ambiguity
    $doctors = $user->doctors()->select('users.id', 'users.name', 'users.email')->get();
    
    return $this->success([
        'patient' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'profile' => $user->patientProfile,
        ],
        'latest_clinical_record' => $latestRecord,
        'previous_clinical_record' => $previousRecord,
        'ckd_stage' => $ckdStage,
        'statistics' => $stats,
        'tasks' => $tasks,
        'doctors' => $doctors,
    ]);
}

    /**
     * Get patient profile with all medical data
     * GET /api/patient/profile
     */
    public function show(Request $request)
    {
        $user = $request->user();
        
        $user->load([
            'patientProfile',
            'doctors',
            'clinicalRecords' => function($q) {
                $q->latest('recorded_at');
            },
            'comorbidities',
            'medications',
            'chemicals' => function($q) {
                $q->latest('id')->limit(10);
            },
            'symptomRecords' => function($q) {
                $q->latest('recorded_at')->limit(20);
            },
            'predictions' => function($q) {
                $q->latest('created_at')->limit(5);
            }
        ]);
        
        return $this->success($user);
    }

    /**
     * Get patient's clinical records history
     * GET /api/patient/clinical-records
     */
    public function getClinicalRecords(Request $request)
    {
        $user = $request->user();
        
        $records = $user->clinicalRecords()
            ->latest('recorded_at')
            ->paginate($request->get('per_page', 15));
        
        return $this->success($records);
    }

    /**
     * Get patient's medication history
     * GET /api/patient/medications
     */
    public function getMedications(Request $request)
    {
        $user = $request->user();
        
        $medications = $user->medications()
            ->latest('id')
            ->paginate($request->get('per_page', 15));
        
        return $this->success($medications);
    }

    /**
     * Get patient's lab results (chemicals)
     * GET /api/patient/chemicals
     */
    public function getChemicals(Request $request)
    {
        $user = $request->user();
        
        $chemicals = $user->chemicals()
            ->latest('id')
            ->paginate($request->get('per_page', 15));
        
        return $this->success($chemicals);
    }

    /**
     * Get patient's comorbidities
     * GET /api/patient/comorbidities
     */
    public function getComorbidities(Request $request)
    {
        $user = $request->user();
        
        $comorbidities = $user->comorbidities()->get();
        
        return $this->success($comorbidities);
    }

    /**
     * Get patient's symptom history
     * GET /api/patient/symptoms
     */
    public function getSymptoms(Request $request)
    {
        $user = $request->user();
        
        $symptoms = $user->symptomRecords()
            ->latest('recorded_at')
            ->paginate($request->get('per_page', 20));
        
        return $this->success($symptoms);
    }

    /**
     * Get patient's health predictions
     * GET /api/patient/predictions
     */
    public function getPredictions(Request $request)
    {
        $user = $request->user();
        
        $predictions = $user->predictions()
            ->latest('created_at')
            ->paginate($request->get('per_page', 10));
        
        return $this->success($predictions);
    }

    /**
     * Get health portal data (educational content)
     * GET /api/patient/health-portal
     */
    public function getHealthPortal(Request $request)
    {
        $user = $request->user();
        $latestRecord = $user->clinicalRecords()->latest('recorded_at')->first();
        
        $healthData = [
            'report_date' => now()->format('F j, Y'),
            'patient_name' => $user->name,
            'ckd_stage' => $this->calculateCkdStage($latestRecord?->egfr),
            'health_score' => $this->calculateHealthScore($latestRecord),
            'biomarkers' => $this->getBiomarkerData($latestRecord),
            'risk_factors' => $this->getRiskFactors($user, $latestRecord),
            'action_plan' => $this->getActionPlan($latestRecord),
            'diet_guide' => $this->getDietGuide($latestRecord),
            'symptoms_to_watch' => $this->getSymptomsToWatch($latestRecord),
            'follow_up_timeline' => $this->getFollowUpTimeline($latestRecord),
        ];
        
        return $this->success($healthData);
    }

    /**
     * Get CKD stage progression chart data
     * GET /api/patient/progression-chart
     */
    public function getProgressionChart(Request $request)
    {
        $user = $request->user();
        
        $records = $user->clinicalRecords()
            ->orderBy('recorded_at', 'asc')
            ->get(['recorded_at', 'egfr', 'creatinine']);
        
        // Convert recorded_at strings to Carbon instances for formatting
        $chartData = [
            'labels' => $records->pluck('recorded_at')->map(function($date) {
                // Ensure $date is a Carbon instance
                if (!$date instanceof Carbon) {
                    $date = Carbon::parse($date);
                }
                return $date->format('M Y');
            }),
            'egfr_values' => $records->pluck('egfr'),
            'creatinine_values' => $records->pluck('creatinine'),
        ];
        
        return $this->success($chartData);
    }

    /**
     * Helper: Calculate CKD Stage
     */
    private function calculateCkdStage(?float $egfr): ?array
    {
        if ($egfr === null) {
            return null;
        }
        
        if ($egfr >= 90) {
            return [
                'stage' => 'Stage 1',
                'level' => 1,
                'description' => 'Normal or high kidney function with signs of kidney damage',
                'color' => 'green',
                'egfr_range' => '≥ 90',
            ];
        } elseif ($egfr >= 60) {
            return [
                'stage' => 'Stage 2',
                'level' => 2,
                'description' => 'Mildly decreased kidney function',
                'color' => 'lightgreen',
                'egfr_range' => '60-89',
            ];
        } elseif ($egfr >= 45) {
            return [
                'stage' => 'Stage 3a',
                'level' => 3,
                'description' => 'Mild to moderate loss of kidney function',
                'color' => 'yellow',
                'egfr_range' => '45-59',
            ];
        } elseif ($egfr >= 30) {
            return [
                'stage' => 'Stage 3b',
                'level' => 3,
                'description' => 'Moderate to severe loss of kidney function',
                'color' => 'orange',
                'egfr_range' => '30-44',
            ];
        } elseif ($egfr >= 15) {
            return [
                'stage' => 'Stage 4',
                'level' => 4,
                'description' => 'Severe loss of kidney function',
                'color' => 'red',
                'egfr_range' => '15-29',
            ];
        } else {
            return [
                'stage' => 'Stage 5',
                'level' => 5,
                'description' => 'Kidney failure (End-stage renal disease)',
                'color' => 'darkred',
                'egfr_range' => '< 15',
            ];
        }
    }

    /**
     * Helper: Calculate health score
     */
    private function calculateHealthScore($clinicalRecord): int
    {
        if (!$clinicalRecord) {
            return 50;
        }
        
        $score = 100;
        
        // Adjust based on eGFR
        if ($clinicalRecord->egfr) {
            if ($clinicalRecord->egfr < 15) $score -= 50;
            elseif ($clinicalRecord->egfr < 30) $score -= 35;
            elseif ($clinicalRecord->egfr < 45) $score -= 20;
            elseif ($clinicalRecord->egfr < 60) $score -= 10;
        }
        
        // Adjust based on blood pressure
        if ($clinicalRecord->systolic_bp) {
            if ($clinicalRecord->systolic_bp > 140) $score -= 15;
            elseif ($clinicalRecord->systolic_bp > 130) $score -= 8;
        }
        
        return max(0, min(100, $score));
    }

    /**
     * Helper: Get biomarker data
     */
    private function getBiomarkerData($clinicalRecord): array
    {
        if (!$clinicalRecord) {
            return [];
        }
        
        $biomarkers = [];
        
        // eGFR
        if ($clinicalRecord->egfr) {
            $biomarkers[] = [
                'key' => 'egfr',
                'label' => 'eGFR - Kidney Function',
                'value' => $clinicalRecord->egfr,
                'unit' => 'mL/min/1.73m²',
                'normal_range' => '≥ 60',
                'status' => $clinicalRecord->egfr >= 60 ? 'normal' : 'warning',
                'explanation' => 'Measures how well your kidneys are filtering waste from your blood.',
            ];
        }
        
        // Creatinine
        if ($clinicalRecord->creatinine) {
            $biomarkers[] = [
                'key' => 'creatinine',
                'label' => 'Creatinine',
                'value' => $clinicalRecord->creatinine,
                'unit' => 'mg/dL',
                'normal_range' => '0.7-1.3',
                'status' => $clinicalRecord->creatinine <= 1.3 ? 'normal' : 'warning',
                'explanation' => 'Waste product from muscle breakdown. Higher levels indicate reduced kidney function.',
            ];
        }
        
        // Blood Pressure
        if ($clinicalRecord->systolic_bp && $clinicalRecord->diastolic_bp) {
            $bpValue = "{$clinicalRecord->systolic_bp}/{$clinicalRecord->diastolic_bp}";
            $isNormal = $clinicalRecord->systolic_bp < 120 && $clinicalRecord->diastolic_bp < 80;
            $biomarkers[] = [
                'key' => 'bp',
                'label' => 'Blood Pressure',
                'value' => $bpValue,
                'unit' => 'mmHg',
                'normal_range' => '< 120/80',
                'status' => $isNormal ? 'normal' : 'warning',
                'explanation' => 'High blood pressure can damage kidney filters over time.',
            ];
        }
        
        return $biomarkers;
    }

    /**
     * Helper: Get risk factors
     */
    private function getRiskFactors($user, $clinicalRecord): array
    {
        $risks = [];
        
        // Blood pressure risk
        if ($clinicalRecord && $clinicalRecord->systolic_bp > 130) {
            $risks[] = [
                'factor' => 'High Blood Pressure',
                'level' => 'high',
                'description' => 'Your blood pressure is above target range for kidney health.',
                'recommendation' => 'Monitor daily and consult your doctor about medication.',
            ];
        }
        
        // Diabetes risk (from medications)
        $hasDiabetesMed = $user->medications()
            ->where('has_diabetes_medication', true)
            ->exists();
        
        if ($hasDiabetesMed) {
            $risks[] = [
                'factor' => 'Diabetes',
                'level' => 'high',
                'description' => 'Diabetes is a leading cause of kidney disease.',
                'recommendation' => 'Control blood sugar levels and monitor regularly.',
            ];
        }
        
        // Smoking risk
        if ($user->patientProfile && $user->patientProfile->smoking_status === 'current') {
            $risks[] = [
                'factor' => 'Smoking',
                'level' => 'medium',
                'description' => 'Smoking reduces blood flow to the kidneys.',
                'recommendation' => 'Consider smoking cessation programs.',
            ];
        }
        
        return $risks;
    }

    /**
     * Helper: Get action plan
     */
    private function getActionPlan($clinicalRecord): array
    {
        $actions = [
            [
                'priority' => 'high',
                'title' => 'Monitor Blood Pressure',
                'description' => 'Check your blood pressure daily and keep a log.',
                'frequency' => 'Daily',
            ],
            [
                'priority' => 'high',
                'title' => 'Take Medications as Prescribed',
                'description' => 'Never skip your kidney-protective medications.',
                'frequency' => 'Daily',
            ],
            [
                'priority' => 'medium',
                'title' => 'Follow Renal Diet',
                'description' => 'Reduce sodium, control protein intake.',
                'frequency' => 'Daily',
            ],
            [
                'priority' => 'medium',
                'title' => 'Stay Hydrated',
                'description' => 'Drink adequate water unless fluid restricted.',
                'frequency' => 'Daily',
            ],
        ];
        
        return $actions;
    }

    /**
     * Helper: Get diet guide
     */
    private function getDietGuide($clinicalRecord): array
    {
        return [
            'eat_more' => [
                ['food' => 'Fresh vegetables', 'reason' => 'Low in sodium and rich in antioxidants'],
                ['food' => 'Berries', 'reason' => 'Anti-inflammatory properties'],
                ['food' => 'Fish', 'reason' => 'Omega-3 fatty acids good for heart and kidneys'],
                ['food' => 'Olive oil', 'reason' => 'Healthy fat source'],
            ],
            'limit' => [
                ['food' => 'Salt and processed foods', 'reason' => 'Increases blood pressure'],
                ['food' => 'Red meat', 'reason' => 'High in protein that creates waste'],
                ['food' => 'Dairy products', 'reason' => 'High in phosphorus'],
                ['food' => 'Potassium-rich foods', 'reason' => 'If potassium levels are high'],
            ],
        ];
    }

    /**
     * Helper: Get symptoms to watch
     */
    private function getSymptomsToWatch($clinicalRecord): array
    {
        return [
            'emergency' => [
                'symptoms' => ['Chest pain', 'Difficulty breathing', 'Severe headache', 'Confusion'],
                'action' => 'Go to emergency room immediately',
            ],
            'urgent' => [
                'symptoms' => ['Blood in urine', 'Severe swelling', 'Decreased urination', 'Nausea'],
                'action' => 'Contact doctor within 24 hours',
            ],
            'monitor' => [
                'symptoms' => ['Fatigue', 'Loss of appetite', 'Muscle cramps', 'Itchy skin'],
                'action' => 'Mention at next appointment',
            ],
        ];
    }

    /**
     * Helper: Get follow-up timeline
     */
    private function getFollowUpTimeline($clinicalRecord): array
    {
        $timeline = [];
        
        if ($clinicalRecord && $clinicalRecord->egfr) {
            if ($clinicalRecord->egfr >= 60) {
                $timeline[] = ['interval' => 'Every 12 months', 'test' => 'Blood tests, blood pressure check'];
            } elseif ($clinicalRecord->egfr >= 30) {
                $timeline[] = ['interval' => 'Every 3-6 months', 'test' => 'Blood tests, urine albumin, blood pressure'];
            } else {
                $timeline[] = ['interval' => 'Every 1-3 months', 'test' => 'Full metabolic panel, nephrologist visit'];
            }
        }
        
        $timeline[] = ['interval' => 'Annually', 'test' => 'Kidney ultrasound, cardiovascular assessment'];
        
        return $timeline;
    }

    /**
     * Helper: Get patient tasks
     */
    private function getPatientTasks($user): array
    {
        $tasks = [];
        
        // Check if medication record exists
        if (!$user->medications()->exists()) {
            $tasks[] = [
                'type' => 'action',
                'title' => 'Complete Medication Assessment',
                'description' => 'Please complete your medication history',
                'priority' => 'high',
                'due_date' => now()->addDays(3)->format('Y-m-d'),
            ];
        }
        
        // Check if recent clinical record exists
        $lastRecord = $user->clinicalRecords()->latest('recorded_at')->first();
        if ($lastRecord && $lastRecord->recorded_at) {
            // Ensure recorded_at is Carbon instance
            $recordedAt = $lastRecord->recorded_at instanceof Carbon 
                ? $lastRecord->recorded_at 
                : Carbon::parse($lastRecord->recorded_at);
            
            if ($recordedAt->diffInMonths(now()) > 6) {
                $tasks[] = [
                    'type' => 'reminder',
                    'title' => 'Schedule Clinical Tests',
                    'description' => 'Time for routine blood tests',
                    'priority' => 'medium',
                    'due_date' => now()->addDays(7)->format('Y-m-d'),
                ];
            }
        } elseif (!$lastRecord) {
            $tasks[] = [
                'type' => 'reminder',
                'title' => 'Schedule Initial Clinical Tests',
                'description' => 'Please schedule your first clinical assessment',
                'priority' => 'high',
                'due_date' => now()->addDays(7)->format('Y-m-d'),
            ];
        }
        
        return $tasks;
    }
}