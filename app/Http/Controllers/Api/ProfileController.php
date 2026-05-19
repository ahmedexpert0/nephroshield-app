<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get user profile with all details
     */
    public function show(Request $request)
    {
        $user = $request->user();
        
        // Load relationships based on role
        if ($user->isDoctor()) {
            $user->load(['doctorProfile', 'patients' => function($q) {
                $q->with(['patientProfile', 'clinicalRecords']);
            }]);
        } elseif ($user->isPatient()) {
            $user->load([
                'patientProfile', 
                'doctors',
                'clinicalRecords' => function($q) {
                    $q->latest('recorded_at')->limit(5);
                },
                'comorbidities',
                'medications',
                'chemicals',
                'symptomRecords' => function($q) {
                    $q->latest('recorded_at')->limit(10);
                }
            ]);
        }
        
        return $this->success($user);
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = $request->user();
        
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:8|confirmed',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }
        
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        
        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return $this->updated($user);
    }

    /**
     * Update doctor profile
     */
    public function updateDoctorProfile(Request $request)
    {
        $user = $request->user();
        
        if (!$user->isDoctor()) {
            return $this->forbidden('Only doctors can update doctor profile');
        }
        
        $request->validate([
            'specialty' => 'required|string|max:255',
            'license_number' => 'required|string|max:255',
            'hospital' => 'required|string|max:255',
        ]);
        
        $profile = $user->doctorProfile;
        
        if (!$profile) {
            $profile = $user->doctorProfile()->create($request->all());
        } else {
            $profile->update($request->all());
        }
        
        return $this->updated($profile, 'Doctor profile updated successfully');
    }

    /**
     * Update patient profile
     */
    /**
 * Update patient profile
 */
public function updatePatientProfile(Request $request)
{
    $user = $request->user();
    
    if (!$user->isPatient()) {
        return $this->forbidden('Only patients can update patient profile');
    }
    
    $request->validate([
        'weight' => 'nullable|numeric',
        'height' => 'nullable|numeric',
        'smoking_status' => 'nullable|string|in:never,former,current',
        'physical_activity_level' => 'nullable|string|in:sedentary,light,moderate,active',
        'age' => 'nullable|integer|min:0|max:150',
        'gender' => 'nullable|string|in:male,female,other',
        'mariage' => 'nullable|integer|in:0,1', // Changed to integer 0 or 1
    ]);
    
    // Convert mariage to integer if provided
    $data = $request->all();
    if ($request->has('mariage')) {
        $data['mariage'] = (int) $request->mariage;
    }
    
    $profile = $user->patientProfile;
    
    if (!$profile) {
        $profile = $user->patientProfile()->create($data);
    } else {
        $profile->update($data);
    }
    
    return $this->updated($profile, 'Patient profile updated successfully');
}

    /**
     * Delete user account
     */
    public function destroy(Request $request)
    {
        $user = $request->user();
        
        // Delete related data
        if ($user->isDoctor()) {
            $user->doctorProfile()->delete();
        } elseif ($user->isPatient()) {
            $user->patientProfile()->delete();
            $user->clinicalRecords()->delete();
            $user->medications()->delete();
            $user->chemicals()->delete();
            $user->symptomRecords()->delete();
        }
        
        $user->delete();
        
        return $this->deleted('Account deleted successfully');
    }
}