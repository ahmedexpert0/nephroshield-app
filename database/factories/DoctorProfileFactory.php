<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorProfileFactory extends Factory
{
    protected $model = \App\Models\DoctorProfile::class;

    public function definition()
    {
        return [
            'specialty' => $this->faker->randomElement(['Nephrology','Cardiology','General']),
            'license_number' => strtoupper($this->faker->bothify('LIC###??')),
            'hospital' => $this->faker->company,
        ];
    }
}