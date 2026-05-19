<?php

namespace App\Http\Controllers\Patient;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\User;








class PatientDashboardController extends Controller
{
    
    public function index()
    {
       
        $user = Auth::user();

        
        $records = $user->clinicalRecords() 
            ->latest('recorded_at')
            ->take(2)
            ->get();

        $latest = $records->first();
        $previous = $records->skip(1)->first();

        
        return Inertia::render('Patient/Dashboard', [
            'latest' => $latest,
            'previous' => $previous,
            'ckdStage' => $this->ckdStage($latest?->egfr),
            'comorbidities' => $user->comorbidities()->pluck('name'),
            'medicationsCount' => $user->medications()->count(),
            'ckdExplainer' => $this->getCKDExplainer($latest?->egfr),
        ]);
    }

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
    public function show(User $patient = null)
    {
        $authContext = Auth::user();
        $user = $patient ?? $authContext;

        // جلب البيانات مع سجلات الأعراض أيضاً
        $user->load(['clinicalRecords', 'comorbidities', 'chemicals', 'medications', 'symptomRecords']);

        $isDoctor = $authContext->type === 'doctor';

        return Inertia::render('Patient/Profile', [
            'patientData' => [
                'info' => $user->only('id', 'name', 'email', 'type'),
                'records' => $user->clinicalRecords,
                'comorbidities' => $user->comorbidities,
                'medications' => $user->medications,
                'chemicals' => $user->chemicals,
                // نرسل كل الأعراض مباشرة هنا ليتم عرضها في جدولها الخاص
                'symptoms' => $isDoctor ? $user->symptomRecords()->latest('recorded_at')->get() : [],
            ],
            'can' => [
                'edit' => $isDoctor,
                'viewSymptoms' => $isDoctor
            ]
        ]);
    }

    private function getCKDExplainer(?float $egfr): array
    {
        if ($egfr === null) return ['message' => 'Please enter your laboratory results to see the analysis.'];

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

 
public function showPredection()
{
    $data = [
        'report_date'     => now()->format('F j, Y'),
        'health_score'    => 72,
        'ckd_stage'       => 3,
 
        // ── Plain-language stage explanation ──────────────────────────────────
        'stage_explanation' => 'Stage 3 CKD means your kidneys are working at 30–59% of normal capacity. Your kidneys still filter your blood, but less efficiently. With the right care you can slow or halt progression. Dialysis is not needed at this stage.',
 
        // ── Biomarkers with patient-friendly explanations ────────────────────
        'biomarkers' => [
            [
                'key'                 => 'egfr',
                'label'               => 'eGFR — Kidney Function Rate',
                'icon'                => '🫘',
                'value'               => '42',
                'unit'                => 'mL/min/1.73m²',
                'status'              => 'warning',
                'status_text'         => 'Below Normal',
                'bar_pct'             => 42,
                'normal_start'        => 60,
                'normal_end'          => 100,
                'range_min'           => '0',
                'range_max'           => '120',
                'normal_min'          => '60',
                'normal_max'          => '120+',
                'patient_explanation' => 'eGFR measures how many mL of blood your kidneys clean per minute — the "speed" of your kidney filter. A healthy value is above 60. Yours is 42 (Stage 3 CKD), meaning your kidneys work at ~42% capacity. The goal is to prevent this from falling further.',
            ],
            [
                'key'                 => 'bp',
                'label'               => 'Blood Pressure',
                'icon'                => '❤️',
                'value'               => '145/92',
                'unit'                => 'mmHg',
                'status'              => 'critical',
                'status_text'         => 'High — Needs Action',
                'bar_pct'             => 75,
                'normal_start'        => 20,
                'normal_end'          => 55,
                'range_min'           => '80/50',
                'range_max'           => '180/120',
                'normal_min'          => '90/60',
                'normal_max'          => '120/80',
                'patient_explanation' => 'High BP and CKD worsen each other in a cycle. Your 145/92 reading means each heartbeat pushes hard against the tiny filters in your kidneys (glomeruli), gradually damaging them. The target for CKD patients is below 130/80 mmHg.',
            ],
            [
                'key'                 => 'creatinine',
                'label'               => 'Serum Creatinine',
                'icon'                => '⚗️',
                'value'               => '1.8',
                'unit'                => 'mg/dL',
                'status'              => 'warning',
                'status_text'         => 'Elevated',
                'bar_pct'             => 60,
                'normal_start'        => 8,
                'normal_end'          => 42,
                'range_min'           => '0',
                'range_max'           => '3',
                'normal_min'          => '0.7',
                'normal_max'          => '1.2',
                'patient_explanation' => 'Creatinine is muscle waste that healthy kidneys clear. When kidneys are damaged it builds up in the blood. Your 1.8 mg/dL is above normal, confirming reduced waste clearance. Combined with your age and sex, it is used to calculate your eGFR.',
            ],
            [
                'key'                 => 'urea',
                'label'               => 'Blood Urea Nitrogen (BUN)',
                'icon'                => '🧪',
                'value'               => '28',
                'unit'                => 'mg/dL',
                'status'              => 'warning',
                'status_text'         => 'Slightly High',
                'bar_pct'             => 58,
                'normal_start'        => 20,
                'normal_end'          => 55,
                'range_min'           => '0',
                'range_max'           => '50',
                'normal_min'          => '7',
                'normal_max'          => '20',
                'patient_explanation' => 'BUN is waste from protein digestion. Your 28 mg/dL is mildly elevated, meaning your kidneys are behind on clearing protein waste. Reducing red meat intake can ease the load.',
            ],
        ],
 
        // ── Plain-language kidney explanation ────────────────────────────────
        'kidney_explanations' => [
            [
                'icon'  => '🔬',
                'title' => 'The Filtering System',
                'text'  => 'Each kidney contains about 1 million tiny filters called nephrons. In CKD, these nephrons become scarred and stop working one by one. Your remaining healthy nephrons compensate by working harder — but over time they can burn out too. The goal of treatment is to protect the nephrons you still have.',
            ],
            [
                'icon'  => '💧',
                'title' => 'Why Waste Builds Up',
                'text'  => 'When fewer nephrons are working, waste products like creatinine and urea accumulate in your bloodstream instead of being removed in your urine. At Stage 3, you may not feel obvious symptoms yet — but the damage is happening silently. Blood tests are our window into what\'s really going on.',
            ],
            [
                'icon'  => '🩺',
                'title' => 'The Blood Pressure Connection',
                'text'  => 'High blood pressure squeezes the tiny capillaries inside your glomeruli (the filtering units). Think of it like kinking a garden hose — the pressure damages the delicate tubing. Over years, this scarring is a major driver of CKD progression. Controlling blood pressure is the single most impactful thing you can do.',
            ],
            [
                'icon'  => '⚡',
                'title' => 'Why You May Feel Tired',
                'text'  => 'Kidneys also produce erythropoietin (EPO), a hormone that signals your bone marrow to produce red blood cells. With CKD, EPO levels often drop, leading to anemia — fewer red blood cells delivering oxygen to your body. This is a common reason patients feel fatigued or short of breath.',
            ],
        ],
 
        // ── Risk factors ────────────────────────────────────────────────────
        'risk_factors' => [
            ['icon' => '🩸', 'label' => 'High Blood Pressure',    'level' => 4, 'color' => 'red',   'description' => 'Your current reading of 145/92 is actively stressing your kidney filters every heartbeat.'],
            ['icon' => '🍬', 'label' => 'Diabetes Risk',          'level' => 2, 'color' => 'amber', 'description' => 'Elevated blood sugar damages the protein coating of kidney filters. Monitor your HbA1c regularly.'],
            ['icon' => '🧂', 'label' => 'High Sodium Intake',     'level' => 3, 'color' => 'amber', 'description' => 'Excess salt raises blood pressure and causes fluid retention, adding strain to your kidneys.'],
            ['icon' => '🚬', 'label' => 'Smoking',                'level' => 1, 'color' => 'green', 'description' => 'Smoking reduces blood flow to the kidneys and accelerates CKD. Not applicable if you are a non-smoker.'],
            ['icon' => '🏃', 'label' => 'Physical Inactivity',    'level' => 2, 'color' => 'amber', 'description' => 'Low activity is linked to higher blood pressure and poor metabolic health, both of which worsen kidney disease.'],
            ['icon' => '🧬', 'label' => 'Family History',         'level' => 2, 'color' => 'blue',  'description' => 'A family history of kidney disease increases your genetic susceptibility. Extra monitoring is recommended.'],
        ],
 
        // ── Action plan ─────────────────────────────────────────────────────
        'action_categories' => [
            [
                'icon'  => '💊',
                'title' => 'Medications',
                'color' => 'linear-gradient(135deg, #6366f1, #4338ca)',
                'steps' => [
                    ['priority' => 'HIGH', 'title' => 'Take Lisinopril Every Day', 'text' => 'Never skip doses. Lisinopril relaxes blood vessels AND actively protects your kidney filters from pressure damage — even beyond its blood pressure effect.'],
                    ['priority' => 'HIGH', 'title' => 'Avoid NSAIDs', 'text' => 'Ibuprofen, naproxen, and similar painkillers constrict blood flow to your kidneys. Use paracetamol instead for pain relief.'],
                    ['priority' => 'MED',  'title' => 'Review Other Medications', 'text' => 'At your next visit, ask your doctor to review ALL your medications — some common drugs accumulate in CKD patients and may need dose adjustment.'],
                ],
            ],
            [
                'icon'  => '🥗',
                'title' => 'Diet & Hydration',
                'color' => 'linear-gradient(135deg, #059669, #047857)',
                'steps' => [
                    ['priority' => 'HIGH', 'title' => 'Reduce Sodium to <2,000 mg/day', 'text' => 'That is roughly 1 teaspoon of salt. Read food labels carefully — processed food, canned soups, and deli meats are hidden salt bombs.'],
                    ['priority' => 'HIGH', 'title' => 'Moderate Your Protein Intake', 'text' => 'Aim for 0.6–0.8g per kg of body weight daily. Too much protein generates extra urea waste that strains your kidneys.'],
                    ['priority' => 'MED',  'title' => 'Stay Hydrated — Carefully', 'text' => 'Aim for 1.5–2 litres of water daily unless your doctor has told you to restrict fluids. Dehydration reduces blood flow to the kidneys.'],
                    ['priority' => 'LOW',  'title' => 'Monitor Potassium & Phosphorus', 'text' => 'At Stage 3, these minerals may start to accumulate. Limit bananas, oranges, potatoes, and dairy if your doctor advises it.'],
                ],
            ],
            [
                'icon'  => '🏃',
                'title' => 'Lifestyle',
                'color' => 'linear-gradient(135deg, #d97706, #b45309)',
                'steps' => [
                    ['priority' => 'HIGH', 'title' => 'Monitor Blood Pressure Daily', 'text' => 'Check at the same time each morning before eating or taking medications. Keep a written log to bring to appointments.'],
                    ['priority' => 'MED',  'title' => '30 Minutes of Walking Daily', 'text' => 'Gentle aerobic exercise lowers blood pressure, improves heart health, and helps maintain a healthy weight — all beneficial for your kidneys.'],
                    ['priority' => 'MED',  'title' => 'Reduce Alcohol',              'text' => 'Alcohol raises blood pressure and can interact with your medications. Limit to no more than 1-2 units per day if at all.'],
                ],
            ],
        ],
 
        // ── Diet guide ───────────────────────────────────────────────────────
        'diet' => [
            'eat_more' => [
                ['emoji' => '🫐', 'food' => 'Berries (Blueberries, Cranberries)', 'reason' => 'Low in potassium, high in antioxidants that reduce kidney inflammation.'],
                ['emoji' => '🥬', 'food' => 'Cauliflower & Cabbage',              'reason' => 'Kidney-friendly vegetables low in potassium and phosphorus.'],
                ['emoji' => '🍎', 'food' => 'Apples',                             'reason' => 'Low potassium, high fibre. Anti-inflammatory properties help reduce CKD progression.'],
                ['emoji' => '🥚', 'food' => 'Egg Whites',                         'reason' => 'High-quality protein with less phosphorus than egg yolk. Good protein source for CKD.'],
                ['emoji' => '🐟', 'food' => 'Oily Fish (2x per week)',            'reason' => 'Omega-3 fatty acids reduce blood pressure and inflammation in kidney tissue.'],
                ['emoji' => '🌿', 'food' => 'Olive Oil',                          'reason' => 'Healthy fat with anti-inflammatory properties. Use instead of butter or processed oils.'],
            ],
            'avoid' => [
                ['emoji' => '🧂', 'food' => 'Processed & Salty Foods',         'reason' => 'Hidden sodium in most packaged foods dramatically raises blood pressure.'],
                ['emoji' => '🥩', 'food' => 'Large Portions of Red Meat',      'reason' => 'Generates large amounts of urea waste, overloading impaired kidney filters.'],
                ['emoji' => '🍌', 'food' => 'High-Potassium Foods',            'reason' => 'Bananas, oranges, potatoes, and tomatoes can cause dangerous potassium build-up.'],
                ['emoji' => '🥛', 'food' => 'Dairy (Large Amounts)',           'reason' => 'High in phosphorus which damaged kidneys struggle to excrete.'],
                ['emoji' => '🥤', 'food' => 'Dark Colas & Soft Drinks',        'reason' => 'Contain phosphoric acid — a direct source of excess phosphorus.'],
                ['emoji' => '🍺', 'food' => 'Alcohol',                         'reason' => 'Raises blood pressure, dehydrates the body, and interacts with Lisinopril.'],
            ],
        ],
 
        // ── Symptoms to watch ───────────────────────────────────────────────
        'symptom_tiers' => [
            [
                'urgency'  => 'emergency',
                'icon'     => '🚨',
                'title'    => 'Go to Emergency Room Immediately',
                'action'   => 'Do not wait — call emergency services or have someone drive you to hospital.',
                'symptoms' => ['Sudden severe chest pain', 'Difficulty breathing at rest', 'Blood pressure above 180/120', 'Sudden confusion or altered consciousness', 'Severe swelling of face or lips'],
            ],
            [
                'urgency'  => 'urgent',
                'icon'     => '⚠️',
                'title'    => 'Call Your Doctor Within 24 Hours',
                'action'   => 'Contact your doctor or clinic the same day these symptoms appear.',
                'symptoms' => ['Blood in urine (pink/red/brown)', 'Severe ankle/leg swelling', 'Decreased urine output', 'Persistent nausea or vomiting', 'Blood pressure consistently above 160/100'],
            ],
            [
                'urgency'  => 'monitor',
                'icon'     => '👁️',
                'title'    => 'Monitor and Mention at Next Visit',
                'action'   => 'Note these symptoms and bring them up at your scheduled appointment.',
                'symptoms' => ['Persistent fatigue', 'Foamy or bubbly urine', 'Dry or itchy skin', 'Muscle cramps (especially at night)', 'Mild headaches', 'Poor appetite'],
            ],
        ],
 
        // ── Medications ─────────────────────────────────────────────────────
        'medications' => [
            [
                'name'      => 'Lisinopril',
                'dose'      => '10 mg · Once Daily',
                'purpose'   => 'Controls blood pressure and — critically — directly protects your kidney filters from hypertensive damage.',
                'mechanism' => 'Lisinopril is an ACE inhibitor. It blocks a hormone called angiotensin II, which normally constricts blood vessels. By blocking it, your blood vessels relax, blood pressure drops, and — very importantly — the pressure inside your kidney filters (glomeruli) decreases significantly. This "renoprotective" effect slows CKD progression independent of its blood pressure effect.',
                'tips'      => ['Take at the same time every day', 'Do not stop suddenly', 'A dry cough is a known side effect — tell your doctor', 'Avoid potassium supplements while taking this'],
            ],
        ],
 
        // ── Follow-up timeline ──────────────────────────────────────────────
        'follow_up_timeline' => [
            ['type' => 'soon',   'when' => 'Within 1–2 Weeks',  'title' => 'Blood Pressure Check & Medication Review',      'description' => 'Visit your doctor to check if Lisinopril dose needs adjustment. Bring your home BP log. Target is below 130/80 mmHg.'],
            ['type' => 'soon',   'when' => 'Within 1 Month',    'title' => 'Repeat Blood Tests (eGFR, Creatinine, BUN)',    'description' => 'After dietary and medication changes, new labs will show whether kidney function is stabilising. Do not skip this test.'],
            ['type' => 'medium', 'when' => 'Every 3 Months',    'title' => 'Nephrologist Follow-Up Appointment',           'description' => 'Regular specialist check-ins allow early detection of progression. Bring a 3-day food diary to discuss with your dietitian.'],
            ['type' => 'medium', 'when' => 'Every 6 Months',    'title' => 'Full Metabolic Panel + Urine Albumin Test',    'description' => 'Urine albumin (protein in urine) is a sensitive early marker of kidney filter damage. This test is essential for monitoring progression.'],
            ['type' => 'long',   'when' => 'Annually',          'title' => 'Kidney Ultrasound + Cardiovascular Assessment', 'description' => 'CKD dramatically increases cardiovascular risk. Annual echo and ECG are recommended. Also check for anaemia (low haemoglobin).'],
        ],
    ];
 
    return Inertia::render('Patient/HealthPortal', [
        'data' => $data,
    ]);
}
    
}
