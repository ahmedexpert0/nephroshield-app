<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChemicalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'total_mercury' => $this->faker->randomFloat(2, 0, 10),
            'lutein_zeaxanthin' => $this->faker->randomFloat(2, 0, 5),
            'urinary_cadmium' => $this->faker->randomFloat(2, 0, 3),
            'lycopene' => $this->faker->randomFloat(2, 0, 5),
            'vitamin_e' => $this->faker->randomFloat(2, 0, 20),
            'sodium' => $this->faker->randomFloat(2, 120, 160),
            'blood_lead' => $this->faker->randomFloat(2, 0, 5),
            'blood_cadmium' => $this->faker->randomFloat(2, 0, 3),
            'blood_selenium' => $this->faker->randomFloat(2, 50, 200),
            'vitamin_d' => $this->faker->randomFloat(2, 10, 60),
            'blood_cobalt' => $this->faker->randomFloat(2, 0, 1),
            'vitamin_a' => $this->faker->randomFloat(2, 20, 80),
            'silicon' => $this->faker->randomFloat(2, 0, 10),
        ];
    }
}