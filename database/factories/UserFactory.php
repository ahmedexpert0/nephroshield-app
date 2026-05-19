<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),

            // ✅ مهم جدًا
            'type' => 'patient', // default
        ];
    }

    /* =====================
     | States
     ===================== */

    public function admin(): static
    {
        return $this->state(fn () => [
            'type' => 'admin',
        ]);
    }

    public function doctor(): static
    {
        return $this->state(fn () => [
            'type' => 'doctor',
        ]);
    }

    public function patient(): static
    {
        return $this->state(fn () => [
            'type' => 'patient',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}