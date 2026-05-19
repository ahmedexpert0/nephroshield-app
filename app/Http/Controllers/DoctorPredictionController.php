<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Providers\FakeCKDPredictor;
use Inertia\Inertia;
use App\Models\User;

class DoctorPredictionController extends Controller
{


public function show(User $user)
{
    $predictor = new FakeCKDPredictor();

    $result = $predictor->predict($user);

    return Inertia::render('Doctor/PredictionReport', [

        'patient' => $user,
        'riskScore' => $result['risk_score'],
        'riskClass' => $result['risk_class'],
        'explanation' => $result['explanation']

    ]);
}
}
