<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // default
            'remember_token' => Str::random(10),
        ];
    }

    /** Create a Filament-admin user */
    public function admin(): static
    {
        return $this->state(fn() => [
            'email' => 'a@a.com',
            'password' => Hash::make('1234'),
        ]);
    }
}
