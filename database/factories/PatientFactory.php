<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;

class PatientFactory extends Factory
{
    protected $model = \App\Models\Patient::class;

    public function definition()
    {
        return [
            'gender' => $this->faker->randomElement([1, 2]),
            'age' => $this->faker->numberBetween(18, 90),
            'created_by' => User::factory(), // تنشئ User تلقائي كمنشئ المريض
        ];
    }
}