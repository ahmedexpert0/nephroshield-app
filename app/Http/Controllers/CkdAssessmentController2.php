<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class CkdAssessmentController extends Controller
{
    // Define all required features for early fusion model
    private const EARLY_FUSION_FEATURES = [
        'has_nsaid', 'LBXHGB', 'LBXTC', 'LBXTR', 'has_diabetes_med', 'URXUCR',
        'sex_male', 'LBXSBU', 'BPQ020', 'BUN_Albumin_ratio', 'DIET_DRXTP225',
        'DIQ010', 'URXUMA', 'LBXSUA', 'LBXBPB', 'RIDAGEYR', 'LBXBCD', 'BMXBMI',
        'DIET_DRXT_V_LEGUMES', 'BPXSY1', 'Waist_Height_ratio', 'DIET_DRXT_G_WHOLE',
        'LBX4PA', 'DIET_DRXT_PF_SOY', 'LBXSAL', 'LBXBCC', 'BMXWAIST', 'URXUCD',
        'LBXTHG', 'BPXDI1', 'DIET_DRXTATOA', 'DIET_DRXTM221', 'race_Mexican_American',
        'race_Other_Hispanic', 'race_NH_White', 'race_NH_Black', 'Pulse_Pressure',
        'has_ace_arb', 'DIET_DRXTP184', 'LBXGLU', 'LBXGH', 'total_medications'
    ];

    public function show()
    {
        return Inertia::render('ClinicalRecords/AssessmentForm');
    }

    public function predict(Request $request)
    {
        $validated = $request->validate([
            'height_cm' => 'required|numeric|min:50|max:250',
            'model_type' => 'required|string|in:early_fusion,stacking,weighted',
            'patientData' => 'required|array',
        ]);

        try {
            $response = Http::timeout(60)->post('https://ckd-api-models.onrender.com/predict', [
                'height_cm' => $validated['height_cm'],
                'model_type' => $validated['model_type'],
                'data' => $this->preparePatientData($validated['patientData'], $validated['height_cm'])
            ]);

            if ($response->successful()) {
                return back()->with('prediction_result', $response->json());
            }

            $errorDetail = $response->json()['detail'] ?? 'Unknown error';
            Log::error('Prediction API Error', ['response' => $errorDetail, 'status' => $response->status()]);
            
            return back()->withErrors([
                'api' => "API Error: " . $errorDetail
            ]);

        } catch (\Exception $e) {
            Log::error('Prediction Connection Error', ['message' => $e->getMessage()]);
            return back()->withErrors(['api' => 'Connection error: ' . $e->getMessage()]);
        }
    }

    public function predictAll(Request $request)
    {
        $validated = $request->validate([
            'height_cm' => 'required|numeric|min:50|max:250',
            'patientData' => 'required|array',
        ]);

        try {
            $response = Http::timeout(90)->post('https://ckd-api-models.onrender.com/predict-all', [
                'height_cm' => $validated['height_cm'],
                'data' => $this->preparePatientData($validated['patientData'], $validated['height_cm'])
            ]);

            if ($response->successful()) {
                return back()->with('comparison_results', $response->json());
            }

            $errorDetail = $response->json()['detail'] ?? 'Unknown error';
            Log::error('PredictAll API Error', ['response' => $errorDetail]);
            
            return back()->withErrors([
                'api' => "API Error: " . $errorDetail
            ]);

        } catch (\Exception $e) {
            Log::error('PredictAll Connection Error', ['message' => $e->getMessage()]);
            return back()->withErrors(['api' => 'Connection error: ' . $e->getMessage()]);
        }
    }

    /**
     * Prepare patient data with all required features and derived calculations
     */
    private function preparePatientData(array $data, float $height_cm): array
    {
        $prepared = [];
        
        // Map all early fusion features with defaults
        foreach (self::EARLY_FUSION_FEATURES as $feature) {
            $prepared[$feature] = $data[$feature] ?? $this->getDefaultValue($feature);
        }
        
        // Calculate derived features
        if (isset($data['LBXSBU']) && isset($data['LBXSAL'])) {
            $prepared['BUN_Albumin_ratio'] = $data['LBXSBU'] / max($data['LBXSAL'], 0.1);
        }
        
        if (isset($data['BPXSY1']) && isset($data['BPXDI1'])) {
            $prepared['Pulse_Pressure'] = $data['BPXSY1'] - $data['BPXDI1'];
        }
        
        if (isset($data['BMXWAIST']) && $height_cm > 0) {
            $prepared['Waist_Height_ratio'] = $data['BMXWAIST'] / $height_cm;
        }
        
        return $prepared;
    }

    /**
     * Get default values for missing features
     */
    private function getDefaultValue(string $feature): float
    {
        $defaults = [
            'has_nsaid' => 0, 'has_diabetes_med' => 0, 'has_ace_arb' => 0, 'total_medications' => 0,
            'sex_male' => 1, 'race_NH_White' => 1, 'race_NH_Black' => 0, 'race_Mexican_American' => 0,
            'race_Other_Hispanic' => 0, 'BPQ020' => 2, 'DIQ010' => 2,
            'BPXSY1' => 120, 'BPXDI1' => 80, 'BMXBMI' => 24.5, 'BMXWAIST' => 88, 'RIDAGEYR' => 45,
            'LBXHGB' => 14.5, 'LBXTC' => 190, 'LBXTR' => 110, 'LBXSBU' => 15, 'LBXSAL' => 4.2,
            'LBXSUA' => 5.0, 'LBXBPB' => 1.0, 'LBXBCD' => 0.2, 'LBX4PA' => 0.05, 'LBXBCC' => 0.1,
            'LBXTHG' => 0.5, 'LBXGLU' => 95, 'LBXGH' => 5.4,
            'URXUCR' => 100, 'URXUMA' => 10, 'URXUCD' => 0.15,
            'DIET_DRXTP225' => 0.1, 'DIET_DRXT_V_LEGUMES' => 20, 'DIET_DRXT_G_WHOLE' => 30,
            'DIET_DRXT_PF_SOY' => 5, 'DIET_DRXTATOA' => 10, 'DIET_DRXTM221' => 0.01,
            'DIET_DRXTP184' => 0.01
        ];
        
        return $defaults[$feature] ?? 0;
    }
}