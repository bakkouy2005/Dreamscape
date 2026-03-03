<?php

namespace Database\Factories;

use App\Models\UserType;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_type_id' => UserType::factory(),
            'user_name' => fake()->userName(),
            'email' => fake()->safeEmail(),
            'password_hash' => fake()->word(),
        ];
    }
}
