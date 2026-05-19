<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\ClinicalRecordController;
use App\Http\Controllers\Doctor\PatientComorbidityController;
use App\Http\Controllers\Doctor\PatientChemicalController;
use App\Http\Controllers\Doctor\PatientMedicationController;
use App\Http\Controllers\Patient\PatientDashboardController;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\MedicationAdherenceController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\DoctorPredictionController;
use App\Http\Controllers\CkdAssessmentController;


use App\Http\Controllers\ImageController;

    /*Route::get('/', function() {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register')
    ]);
});*/

Route::get('/', function() {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/docs', fn () => Inertia::render('Docs'))->name('docs');

Route::middleware(['auth', 'role:admin'])
    ->get('/admin', fn () => Inertia::render('Admin/Dashboard'))
    ->name('admin.dashboard');

Route::middleware(['auth', 'role:doctor'])
    ->get('/doctor', [App\Http\Controllers\Doctor\DoctorDashboardController::class, 'index'])
    ->name('doctor.dashboard');



Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient', [PatientDashboardController::class, 'index'])
         ->name('patient.dashboard');
    Route::get('/patient/health-portal', [PatientDashboardController::class, 'showPredection'])
         ->name('patient.health-portal');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    return match ($user->type) {
        'admin'   => redirect()->route('admin.dashboard'),
        'doctor'  => redirect()->route('doctor.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default   => redirect('/'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->prefix('doctor')->group(function () {
    Route::get('/patients', [PatientController::class, 'index'])->name('doctor.patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('doctor.patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('doctor.patients.store');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('doctor.patients.show');
    Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('doctor.patients.edit');
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('doctor.patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('doctor.patients.destroy');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/clinical-records', [ClinicalRecordController::class, 'index'])->name('clinical-records.index');
    Route::get('/clinical-records/create', [ClinicalRecordController::class, 'create'])->name('clinical-records.create');
    Route::post('/clinical-records', [ClinicalRecordController::class, 'store'])->name('clinical-records.store');
    Route::get('/clinical-records/{clinicalRecord}/edit', [ClinicalRecordController::class, 'edit'])->name('clinical-records.edit');
    Route::put('/clinical-records/{clinicalRecord}', [ClinicalRecordController::class, 'update'])->name('clinical-records.update');
    Route::delete('/clinical-records/{clinicalRecord}', [ClinicalRecordController::class, 'destroy'])->name('clinical-records.destroy');
});

Route::get(
    '/patients/{patient}/comorbidities',
    [PatientComorbidityController::class, 'edit']
)->name('patients.comorbidities.edit');

Route::put(
    '/patients/{patient}/comorbidities',
    [PatientComorbidityController::class, 'update']
)->name('doctor.patients.comorbidities.update');

Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth', 'role:doctor'])
    ->group(function () {

        Route::get(
            '/patients/{patient}/chemicals/create',
            [PatientChemicalController::class, 'create']
        )->name('patients.chemicals.create');

        Route::post(
            '/patients/{patient}/chemicals',
            [PatientChemicalController::class, 'store']
        )->name('patients.chemicals.store');
    });

    Route::get(
        '/patients/{patient}/medications/create',
        [PatientMedicationController::class, 'create']
    )->name('patients.medications.create');

    Route::post(
        '/patients/{patient}/medications',
        [PatientMedicationController::class, 'store']
    )->name('patients.medications.store');

    // للمريض: يرى بروفايله الخاص فقط
    Route::middleware(['auth', 'role:patient'])->get('/my-profile', [PatientDashboardController::class, 'show'])->name('patient.profile1');;

    // للطبيب: يرى بروفايل أي مريض يختاره
    Route::middleware(['auth', 'role:doctor'])->get('/doctor/patients/{patient}/profile', [PatientDashboardController::class, 'show'])->name('doctor.patient.profile1');

    Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::post('/symptoms', [SymptomController::class, 'store'])->name('symptoms.store');
    });
    


Route::middleware(['auth', 'verified'])->group(function () {

    // --- مسارات الطبيب (Doctor Routes) ---
    // الوصول لهذه المسارات يجب أن يكون مقيداً للأطباء فقط في نظامك
    Route::prefix('doctor')->name('doctor.')->group(function () {
        
        // عرض واجهة اختيار الأدوية لمريض معين
        Route::get('/patients/{patient}/medications/manage', [MedicationAdherenceController::class, 'manageForDoctor'])
            ->name('patients.meds.manage');

        // حفظ قائمة الأدوية التي اختارها الطبيب للمريض
        Route::post('/patients/{patient}/medications/store', [MedicationAdherenceController::class, 'storeAssignedMeds'])
            ->name('patients.meds.store');
            
        // جلب التحليل (Adherence Insight) - يمكن استدعاؤه عبر API أو Inertia
        Route::get('/patients/{patient}/adherence-insight', [MedicationAdherenceController::class, 'getAdherenceInsight'])
            ->name('patients.adherence.insight');
    });

    // --- مسارات المريض (Patient Routes) ---
    Route::prefix('patient')->name('patient.')->group(function () {
        
        // تسجيل تناول الدواء أو نسيانه
        Route::post('/medications/log', [MedicationAdherenceController::class, 'logDaily'])
            ->name('meds.log');
        
        
        Route::get('/medications/daily', [MedicationAdherenceController::class, 'showDailyLog'])
            ->name('meds.daily'); 

        Route::post('/medications/log', [MedicationAdherenceController::class, 'logDaily'])
            ->name('meds.log');
        });
        // (اختياري) عرض صفحة السجل اليومي للمريض
        // Route::get('/daily-log', [MedicationAdherenceController::class, 'showDailyLog'])->name('meds.daily');
    

});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () {
    // ... existing routes
    Route::get('/patients/{patient}/prediction-report', [App\Http\Controllers\Doctor\PredictionController::class, 'show'])
        ->name('doctor.patients.prediction');
});



Route::middleware(['auth'])->group(function () {
    Route::post('/upload-image', [ImageController::class, 'upload'])->name('image.upload');
    Route::post('/bulk-optimize-images', [ImageController::class, 'bulkOptimize'])->name('image.bulk-optimize');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/ckd/assessment/{patient?}', [CkdAssessmentController::class, 'show'])->name('ckd.assessment');
Route::post('/ckd/predict/{patient?}', [CkdAssessmentController::class, 'predict'])->name('ckd.predict');
Route::get('/ckd/full-report/{patient?}', [CkdAssessmentController::class, 'fullReport'])->name('ckd.full-report');
    Route::post('/ckd/predict-all', [CkdAssessmentController::class, 'predictAll'])->name('ckd.predict-all');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'time' => now(),
    ]);
});
Route::get('/version', function () {
    return response()->json([
        'version' => trim(file_get_contents(base_path('version.txt')))
    ]);
});
Route::get('/health/db', function () {
    DB::connection()->getPdo();
    return 'ok';
});



require __DIR__.'/auth.php';
