<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock DB facade so observers and Eloquent don't break
        DB::shouldReceive('table')
            ->with('cache')
            ->andReturnSelf();
        DB::shouldReceive('where')->andReturnSelf();
        DB::shouldReceive('delete')->andReturn(true);

        // Mock stock_transfers table calls
        DB::shouldReceive('table')
            ->with('stock_transfers')
            ->andReturnSelf();
        DB::shouldReceive('insert')->andReturn(true);

        // Mock transaction methods used internally by Eloquent
        DB::shouldReceive('beginTransaction')->andReturn(true);
        DB::shouldReceive('commit')->andReturn(true);
        DB::shouldReceive('rollBack')->andReturn(true);
    }

    
    /**
     * A basic feature test example.
     */
    public function test_stock_successfully_transferred_between_warehouses(): void
    {
        $fromWarehouse = Warehouse::factory()->create();
        $toWarehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();
        $user = User::factory()->create();
        $this->actingAs($user);

        $stock = Stock::create([
            'warehouse_id' => $fromWarehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 100,
            'user_id' => $user->id,
        ]);

        $transfer = StockTransfer::create([
            'from_warehouse_id' => $fromWarehouse->id,
            'to_warehouse_id' => $toWarehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 20,
            'user_id' => $user->id,
            'type' => 'stock_transferred',
        ]);

        // Assert source warehouse stock reduced
        $this->assertEquals(80, $stock->fresh()->quantity);

        // Assert destination warehouse stock increased
        $this->assertEquals(
            20,
            Stock::where('warehouse_id', $toWarehouse->id)->first()->quantity
        );
    }
}
