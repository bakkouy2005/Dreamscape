<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TradeItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'trade_id' => Trade::factory(),
            'item_id' => Item::factory(),
            'from_user_id' => User::factory(),
            'quantity' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
