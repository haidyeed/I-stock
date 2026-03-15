<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InventoryItem>
 */
class InventoryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucfirst($this->faker->word()), 
            'sku' => strtoupper(fake()->unique()->bothify('??-####')), // e.g., "AB-1234"
            'price' => $this->faker->randomFloat(2, 50, 1500000), // between 50–1500000
            'order' => $this->faker->numberBetween(1, 100),
            'status' => 1,
        ];
    }
}