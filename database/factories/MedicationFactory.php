<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'has_diabetes_medication' => $this->faker->boolean(),
            'has_cardio_medication' => $this->faker->boolean(),
            'has_diuretic' => $this->faker->boolean(),
            'total_medications' => $this->faker->numberBetween(0, 8),
        ];
    }
}