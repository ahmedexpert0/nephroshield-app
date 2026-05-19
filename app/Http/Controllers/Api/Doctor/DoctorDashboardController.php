<?php

namespace App\Http\Controllers\Api\Doctor;

use App\Http\Controllers\Controller;

class DoctorDashboardController extends Controller
{
    /**
     * Display doctor dashboard info
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'title' => 'Doctor Dashboard',
            ],
            
        ], 200);
    }
}