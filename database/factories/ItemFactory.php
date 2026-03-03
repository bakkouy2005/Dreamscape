<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'description' => fake()->text(),
            'item_type' => fake()->word(),
            'rarity' => fake()->word(),
            'required_level' => fake()->numberBetween(-10000, 10000),
            'power' => fake()->numberBetween(-10000, 10000),
            'speed' => fake()->numberBetween(-10000, 10000),
            'durability' => fake()->numberBetween(-10000, 10000),
            'magic_property' => fake()->word(),
            'created_at' => fake()->dateTime(),
        ];
    }
}
