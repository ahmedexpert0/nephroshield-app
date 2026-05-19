<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SymptomRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SymptomController extends Controller
{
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

        SymptomRecord::create($data);

        return redirect()->back()->with('success', 'Symptoms recorded!');
    }
}
