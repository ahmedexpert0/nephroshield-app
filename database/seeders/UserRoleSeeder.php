<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DoctorProfile;
use Spatie\Permission\Models\Role;
use App\Models\Comorbidity;
use App\Models\Chemical;
use App\Models\Medication;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {

        /*
        |--------------------------------------------------------------------------
        | 0️⃣ Comorbidities
        |--------------------------------------------------------------------------
        */
        $comorbidities = [
            'Hypertension',
            'Obesity',
            'Cancer',
            'Asthma',
            'Heart Failure',
            'Diabetes Type 1',
            'Diabetes Type 2',
            'Anemia',
        ];

        foreach ($comorbidities as $name) {
            Comorbidity::firstOrCreate([
                'name' => $name,
            ]);
        }
        /*
        |--------------------------------------------------------------------------
        | 1️⃣ Roles
        |--------------------------------------------------------------------------
        */
        $adminRole   = Role::firstOrCreate(['name' => 'admin']);
        $doctorRole  = Role::firstOrCreate(['name' => 'doctor']);
        $patientRole = Role::firstOrCreate(['name' => 'patient']);

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ Admin
        |--------------------------------------------------------------------------
        */
        $admin = User::firstOrCreate(
            ['email' => 'admin@ckd.local'],
            [
                'name'              => 'Admin System',
                'password'          => bcrypt('password'),
                'email_verified_at' => now(),
                'type'              => 'admin',
            ]
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ Doctors
        |--------------------------------------------------------------------------
        */
        $doctors = User::factory(5)
            ->doctor()
            ->create()
            ->each(function (User $doctor) use ($doctorRole) {
                $doctor->assignRole($doctorRole);

                DoctorProfile::factory()->create([
                    'user_id' => $doctor->id,
                ]);
            });

        /*
        |--------------------------------------------------------------------------
        | 4️⃣ Patients
        |--------------------------------------------------------------------------
        */
        $patients = User::factory(20)
            ->patient()
            ->create()
            ->each(function (User $patient) use ($patientRole, $doctors) {

                $patient->assignRole($patientRole);

                // ربط المريض بـ 1–3 أطباء
                $patient->doctors()->attach(
                    $doctors->random(rand(1, 3))->pluck('id')->toArray()
                );
                $patient->comorbidities()->attach(
                    Comorbidity::inRandomOrder()->take(rand(0, 3))->pluck('id')->toArray()
                );
                
            });
            $patients->each(function ($patient) {
                Chemical::factory()
                    ->count(rand(1, 3))
                    ->create([
                        'user_id' => $patient->id,
                    ]);
            });

            $patients->each(function ($patient) {
                Medication::factory()
                    ->count(rand(1, 3))
                    ->create([
                        'user_id' => $patient->id,
                    ]);
            });
    }
}