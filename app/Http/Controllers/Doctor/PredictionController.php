<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    public function show(User $patient)
    {
        $patient->load(['clinicalRecords', 'chemicals', 'comorbidities', 'medications']);

        $report = [

            // ── Report metadata ───────────────────────────────────────
            'metadata' => [
                'report_no'       => 'CKD-' . strtoupper(substr(md5($patient->id . now()), 0, 8)),
                'generation_date' => now()->format('d M Y, H:i'),
                'model_version'   => 'CKD-Predict v4.2 · Multi-Modal',
            ],

            // ── Primary AI score ──────────────────────────────────────
            'primary_score' => [
                'value' => 72,
                'label' => 'Critical Risk',
                'delta' => '+5.2% since last visit',
            ],

            'ckd_stage' => 3,

            // ── AI Clinical narrative ─────────────────────────────────
            'narrative' => [
                'confidence' => 87,
                'text' => 'The model identifies this patient as high-risk for progression from CKD Stage 3b to Stage 4 within 12 months. The decision is primarily driven by a critical spike in urinary albumin-to-creatinine ratio (ACR 350 mg/g — up from 120 mg/g four months ago), signalling accelerating glomerular barrier breakdown. This is compounded by persistently uncontrolled Stage II hypertension (155/95 mmHg), which the model identifies as the primary hemodynamic driver of ongoing nephron loss. The synergistic interaction between Type 2 Diabetes and cardiovascular disease history multiplies the risk by a factor of 2.4×. Without intervention, the projected eGFR trajectory reaches Stage 4 threshold (< 30 mL/min) in approximately 8 months.',
                'flags' => [
                    ['type' => 'critical', 'icon' => '⚠', 'text' => 'Rapid eGFR decline — −4 mL/min/month'],
                    ['type' => 'critical', 'icon' => '⚠', 'text' => 'ACR tripled in 4 months'],
                    ['type' => 'warning',  'icon' => '↑', 'text' => 'Uncontrolled hypertension'],
                    ['type' => 'info',     'icon' => 'i', 'text' => 'Subtherapeutic RAAS blockade detected'],
                ],
            ],

            // ── Explainable AI features ───────────────────────────────
            'xai' => [
                'summary' => 'The model weighted four key clinical signals to reach this decision. Albuminuria is the dominant predictor — its rapid rise alone would place this patient in the high-risk category. Blood pressure control failure is the second strongest driver, directly accelerating glomerular injury. The combined diabetes-cardiovascular comorbidity acts as a risk multiplier across all other features.',
                'features' => [
                    [
                        'name'      => 'Albuminuria (ACR)',
                        'value'     => '350 mg/g ↑',
                        'icon'      => '🧪',
                        'weight'    => 34,
                        'direction' => 'negative',
                    ],
                    [
                        'name'      => 'Blood Pressure',
                        'value'     => '155/95 mmHg',
                        'icon'      => '🩺',
                        'weight'    => 28,
                        'direction' => 'negative',
                    ],
                    [
                        'name'      => 'Diabetes + CVD (combined)',
                        'value'     => 'Active comorbidities',
                        'icon'      => '🔗',
                        'weight'    => 22,
                        'direction' => 'negative',
                    ],
                    [
                        'name'      => 'Medication Adequacy',
                        'value'     => 'Lisinopril 5 mg (low dose)',
                        'icon'      => '💊',
                        'weight'    => 16,
                        'direction' => 'warning',
                    ],
                ],
            ],

            // ── Risk factors ──────────────────────────────────────────
            'risk_factors' => [
                [
                    'label'         => 'Hypertension (Stage II)',
                    'current_value' => '155/95 mmHg',
                    'severity'      => 'high',
                    'impact'        => 'Primary driver',
                ],
                [
                    'label'         => 'Type 2 Diabetes Mellitus',
                    'current_value' => 'Active — HbA1c pending',
                    'severity'      => 'high',
                    'impact'        => 'Diabetic nephropathy',
                ],
                [
                    'label'         => 'Cardiovascular Disease',
                    'current_value' => 'History confirmed',
                    'severity'      => 'high',
                    'impact'        => '×2.4 risk multiplier',
                ],
                [
                    'label'         => 'Anemia of CKD',
                    'current_value' => 'Hb 10.8 g/dL',
                    'severity'      => 'medium',
                    'impact'        => 'Reduced EPO',
                ],
                [
                    'label'         => 'Borderline Hyperkalemia',
                    'current_value' => 'K⁺ 5.4 mEq/L',
                    'severity'      => 'medium',
                    'impact'        => 'Arrhythmia risk',
                ],
                [
                    'label'         => 'Subtherapeutic RAAS Block',
                    'current_value' => 'Lisinopril 5 mg only',
                    'severity'      => 'medium',
                    'impact'        => 'Missed renoprotection',
                ],
            ],

            // ── Longitudinal trends ───────────────────────────────────
            'trends' => [
                ['month' => 'Oct', 'egfr' => 58, 'risk' => 45],
                ['month' => 'Nov', 'egfr' => 55, 'risk' => 48],
                ['month' => 'Dec', 'egfr' => 52, 'risk' => 55],
                ['month' => 'Jan', 'egfr' => 48, 'risk' => 62],
                ['month' => 'Feb', 'egfr' => 42, 'risk' => 72],
            ],

            'chart_stats' => [
                ['label' => 'eGFR Δ (4 mo)',       'value' => '−16',         'bad' => true],
                ['label' => 'Rate of decline',      'value' => '−4/mo',      'bad' => true],
                ['label' => 'Projected Stage 4',    'value' => '~8 months',   'bad' => true],
            ],

            // ── Key laboratory results ────────────────────────────────
            'labs' => [
                [
                    'name'     => 'eGFR (CKD-EPI)',
                    'value'    => '42',
                    'unit'     => 'mL/min/1.73m²',
                    'status'   => 'Critical',
                    'ref'      => '≥ 60',
                    'vp'       => 42,
                    'np_start' => 60,
                    'np_end'   => 100,
                    'note'     => 'Stage 3b CKD. Rapid decline of −4/mo — immediate intervention required.',
                ],
                [
                    'name'     => 'Urine ACR',
                    'value'    => '350',
                    'unit'     => 'mg/g',
                    'status'   => 'Critical',
                    'ref'      => '< 30',
                    'vp'       => 90,
                    'np_start' => 0,
                    'np_end'   => 8,
                    'note'     => 'Category A3. Strongest predictor in model — tripled in 4 months.',
                ],
                [
                    'name'     => 'Blood Pressure',
                    'value'    => '155/95',
                    'unit'     => 'mmHg',
                    'status'   => 'Critical',
                    'ref'      => '< 130/80',
                    'vp'       => 80,
                    'np_start' => 0,
                    'np_end'   => 38,
                    'note'     => 'Persistent Stage II hypertension — primary hemodynamic driver.',
                ],
                [
                    'name'     => 'Serum Creatinine',
                    'value'    => '2.1',
                    'unit'     => 'mg/dL',
                    'status'   => 'High',
                    'ref'      => '0.7–1.3',
                    'vp'       => 72,
                    'np_start' => 15,
                    'np_end'   => 40,
                    'note'     => 'Rising trend — up from 1.8 mg/dL at last visit.',
                ],
                [
                    'name'     => 'Serum Potassium',
                    'value'    => '5.4',
                    'unit'     => 'mEq/L',
                    'status'   => 'Borderline',
                    'ref'      => '3.5–5.1',
                    'vp'       => 73,
                    'np_start' => 22,
                    'np_end'   => 62,
                    'note'     => 'Monitor — RAAS uptitration may worsen. Avoid K⁺ supplements.',
                ],
                [
                    'name'     => 'Hemoglobin',
                    'value'    => '10.8',
                    'unit'     => 'g/dL',
                    'status'   => 'High',
                    'ref'      => '13.5–17.5',
                    'vp'       => 38,
                    'np_start' => 52,
                    'np_end'   => 88,
                    'note'     => 'Anemia of CKD — consider ESA therapy if Hb drops below 10.',
                ],
            ],

            // ── Recommendations ───────────────────────────────────────
            'recommendations' => [
                [
                    'icon'      => '💊',
                    'urgency'   => 'Urgent',
                    'category'  => 'New Medication',
                    'title'     => 'Initiate SGLT2 Inhibitor — Dapagliflozin 10 mg/day',
                    'text'      => 'CREDENCE and DAPA-CKD trials demonstrate a 39% relative risk reduction in CKD progression, independent of glycemic control. Indicated when ACR > 300 mg/g.',
                    'rationale' => 'This is the single highest-impact intervention available. The model estimates it alone can reduce the 12-month risk score from 72% to approximately 50%.',
                    'evidence'  => 'Level 1A · RCT (DAPA-CKD 2020)',
                ],
                [
                    'icon'      => '💉',
                    'urgency'   => 'Urgent',
                    'category'  => 'Medication Adjustment',
                    'title'     => 'Uptitrate Lisinopril: 5 mg → 20 mg daily',
                    'text'      => 'Current dose is subtherapeutic for this level of albuminuria. Target SBP < 120 mmHg per SPRINT-CKD. Recheck K⁺ and creatinine at 1 and 2 weeks after each step.',
                    'rationale' => 'The model flags RAAS underdosing as contributing 16% of excess risk. Adequate uptitration combined with SGLT2i is projected to reduce ACR by 40–55%.',
                    'evidence'  => 'Level 1B · KDIGO CKD 2024',
                ],
                [
                    'icon'      => '🩺',
                    'urgency'   => 'High',
                    'category'  => 'Diagnostic',
                    'title'     => 'Renal Doppler Ultrasound + Biopsy Evaluation',
                    'text'      => 'Assess renovascular resistance. The rapid ACR trajectory warrants exclusion of concurrent FSGS or IgA nephropathy. Biopsy indication threshold is met.',
                    'rationale' => 'An alternative structural diagnosis would change the treatment pathway significantly. Rule out before finalising the pharmacological plan.',
                    'evidence'  => 'KDIGO Guideline 2024',
                ],
                [
                    'icon'      => '🥗',
                    'urgency'   => 'High',
                    'category'  => 'Dietary Referral',
                    'title'     => 'Renal Dietitian — Very Low Protein Diet + Ketoanalogues',
                    'text'      => 'VLPD (0.3–0.5 g/kg/day) + ketoanalogues delays dialysis onset by 12–24 months in Stage 3–4 CKD. Initiate dietary recall at next consultation.',
                    'rationale' => 'Dietary protein restriction reduces urea generation and intra-glomerular pressure, complementing the pharmacological strategy.',
                    'evidence'  => 'Level 2B · Meta-analysis',
                ],
                [
                    'icon'      => '📊',
                    'urgency'   => 'Medium',
                    'category'  => 'Monitoring Protocol',
                    'title'     => 'Monthly eGFR, ACR, K⁺ for 3 months — alert if eGFR < 30',
                    'text'      => 'High rate of decline warrants monthly rather than quarterly monitoring. Configure an automated clinical alert if eGFR drops below the Stage 4 threshold.',
                    'rationale' => 'Early detection of further decline enables timely escalation. Establish cardiology co-management given the cardio-renal overlap profile.',
                    'evidence'  => 'KDIGO CKD Monitoring 2024',
                ],
            ],
        ];

        $patientData = [
            'id'        => $patient->id,
            'name'      => $patient->name,
            'dob'       => optional($patient->date_of_birth)->format('d M Y') ?? 'N/A',
            'age'       => $patient->age                                       ?? 'N/A',
            'gender'    => $patient->gender                                    ?? 'N/A',
            'physician' => 'Dr. ' . (Auth::user()->name ?? 'Attending'),
        ];

        return Inertia::render('Doctor/PredictionReport', [
            'patient' => $patientData,
            'report'  => $report,
        ]);
    }
}