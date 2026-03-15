<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stock>
 */
class StockFactory extends Factory
{
    protected $model = Stock::class;
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'inventory_item_id' => InventoryItem::factory(),
            'quantity' => $this->faker->numberBetween(10, 200),
            'user_id' => User::factory(),
            'status' => 1,
        ];
    }

    /**
     * After creating a Stock, also create a StockTransfer row.
     */
    public function configure()
    {
        return $this->afterCreating(function (Stock $stock) {
            StockTransfer::create([
                'from_warehouse_id' => $stock->warehouse_id,
                'to_warehouse_id' => null,
                'inventory_item_id' => $stock->inventory_item_id,
                'quantity' => $stock->quantity,
                'user_id' => $stock->user_id,
                'type' => 'stock_added',
            ]);
        });
    }
}