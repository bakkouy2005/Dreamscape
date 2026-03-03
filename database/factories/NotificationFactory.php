<?php

namespace Database\Factories;

use App\Models\Trade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'trade_id' => Trade::factory(),
            'notification_type' => fake()->word(),
            'message' => fake()->word(),
            'is_read' => fake()->boolean(),
            'created_at' => fake()->dateTime(),
        ];
    }
}
