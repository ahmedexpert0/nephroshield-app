<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Doctor\PatientManagementController;

use App\Http\Controllers\Api\Patient\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
    Route::put('/profile/doctor', [ProfileController::class, 'updateDoctorProfile']);
    Route::put('/profile/patient', [ProfileController::class, 'updatePatientProfile']);
    
    // Admin only routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function() {
            return response()->json(['message' => 'Admin dashboard']);
        });
    });
    
    // Doctor only routes
    Route::middleware(['role:doctor'])->prefix('doctor')->group(function () {
        Route::get('/dashboard', function() {
            return response()->json(['message' => 'Doctor dashboard']);
        });
        
        // Patient Management Routes
        Route::prefix('patients')->group(function () {
            // Basic CRUD
            Route::get('/', [PatientManagementController::class, 'index']);
            Route::post('/', [PatientManagementController::class, 'store']);
            Route::get('/{id}', [PatientManagementController::class, 'show']);
            Route::put('/{id}', [PatientManagementController::class, 'update']);
            Route::delete('/{id}', [PatientManagementController::class, 'destroy']);
            
            // Clinical Records
            Route::get('/{id}/clinical-records', [PatientManagementController::class, 'getClinicalRecords']);
            Route::post('/{id}/clinical-records', [PatientManagementController::class, 'addClinicalRecord']);
            Route::delete('/patients/{id}/clinical-records/{recordId}', [PatientManagementController::class, 'deleteClinicalRecord']);
            // Comorbidities
            Route::get('/{id}/comorbidities', [PatientManagementController::class, 'getComorbidities']);
            Route::post('/{id}/comorbidities', [PatientManagementController::class, 'addComorbidity']);
            Route::delete('/{id}/comorbidities/{comorbidityId}', [PatientManagementController::class, 'removeComorbidity']);
            
            // Medications
            Route::get('/{id}/medications', [PatientManagementController::class, 'getMedications']);
            Route::post('/{id}/medications', [PatientManagementController::class, 'prescribeMedication']);
            Route::put('/{id}/medications/{medicationId}', [PatientManagementController::class, 'updateMedication']);
            
            // Chemicals / Lab Results
            Route::get('/{id}/chemicals', [PatientManagementController::class, 'getChemicals']);
            Route::post('/{id}/chemicals', [PatientManagementController::class, 'addChemical']);
        });
    });
    
    // Patient only routes
    // Patient only routes
Route::middleware(['role:patient'])->prefix('patient')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/profile', [DashboardController::class, 'show']);
    
    // Medical data
    Route::get('/clinical-records', [DashboardController::class, 'getClinicalRecords']);
    Route::get('/medications', [DashboardController::class, 'getMedications']);
    Route::get('/chemicals', [DashboardController::class, 'getChemicals']);
    Route::get('/comorbidities', [DashboardController::class, 'getComorbidities']);
    Route::get('/symptoms', [DashboardController::class, 'getSymptoms']);
    Route::get('/predictions', [DashboardController::class, 'getPredictions']);
    
    // Health portal & analytics
    Route::get('/health-portal', [DashboardController::class, 'getHealthPortal']);
    Route::get('/progression-chart', [DashboardController::class, 'getProgressionChart']);
});
});

// Health check
Route::get('/health', function() {
    return response()->json([
        'status' => 'ok', 
        'timestamp' => now(),
        'app' => 'CKD Management API'
    ]);
});