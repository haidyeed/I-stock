<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Warehouse>
 */
class WarehouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Generate a unique composite combo string as (name + location) are a composite unique 
        // Get one unique word
        $uniqueCombo = $this->faker->unique()->sentence(4);

        // Split the word into two parts (first half = name, second half = location)
        $half = (int) ceil(strlen($uniqueCombo) / 2);
        $name = ucfirst(substr($uniqueCombo, 0, $half));
        $location = ucfirst(substr($uniqueCombo, $half));

        return [
            'name' => ucfirst($name ), 
            'location' => ucfirst($location),
            'order' => $this->faker->numberBetween(1, 100),
            'status' => 1,
        ];
    }
}