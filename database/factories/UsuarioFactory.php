<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usuario>
 */
class UsuarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->username(),
            'correo' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'imagen' => 'default.png',
            'rol' => fake()->randomElement(['admin', 'user']),
        ];
    }
}
