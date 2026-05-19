<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SymptomRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SymptomController extends Controller
{
    /**
     * Store a new symptom record for the authenticated patient
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'fatigue' => 'boolean',
            'swelling' => 'boolean',
            'nausea' => 'boolean',
            'low_urine' => 'boolean',
            'shortness_of_breath' => 'boolean',
            'severity' => 'integer|min:1|max:10',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();
        $data['recorded_at'] = now();

        $record = SymptomRecord::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Symptoms recorded successfully',
            'data' => [
                'symptom_record' => $record
            ]
        ]);
    }
}