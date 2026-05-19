<?php

namespace App\Policies;

use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PatientProfilePolicy
{
    public function view(User $user, PatientProfile $profile): bool
    {
        // Admin يشوف الكل
        if ($user->type === 'admin') {
            return true;
        }

        // المريض يشوف ملفه فقط
        if ($user->type === 'patient') {
            return $profile->user_id === $user->id;
        }

        // الطبيب يشوف مرضاه فقط
        if ($user->type === 'doctor') {
            return $user->patients()->where('users.id', $profile->user_id)->exists();
        }

        return false;
    }

    public function update(User $user, PatientProfile $profile): bool
    {
        // فقط الطبيب أو الأدمن
        if ($user->type === 'admin') {
            return true;
        }

        if ($user->type === 'doctor') {
            return $user->patients()->where('users.id', $profile->user_id)->exists();
        }

        return false;
    }
}