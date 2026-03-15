<?php

namespace Tests\Unit;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_stock_quantity_prevented_from_going_below_zero(): void
    {
    
        $warehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();
        $user = User::factory()->create();

        $stock = Stock::create([
            'warehouse_id' => $warehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 5,
            'user_id' => $user->id,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Quantity must always be greater than or equals zero.');

        $stock->quantity = -1;
        $stock->save();

    }
}
