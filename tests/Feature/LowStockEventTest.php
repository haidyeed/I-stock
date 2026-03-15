<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_low_stock_detected_event_fired_when_quantity_is_low(): void
    {
        // mock the Log
        Log::shouldReceive('channel')
            ->with('notification')
            ->andReturnSelf();

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message) {
                return str_contains($message, 'Low stock detected for item')
                    && str_contains($message, 'Email notification sent.');
            });

        $warehouse = Warehouse::factory()->create();
        $item = InventoryItem::factory()->create();
        $user = User::factory()->create();

        // create a stock with low quantity to dispatch the event listener
        $stock = new Stock([
            'warehouse_id' => $warehouse->id,
            'inventory_item_id' => $item->id,
            'quantity' => 20,
            'user_id' => $user->id,
        ]);

        $stock->save();

        // Assert: Here expectations on Log facade are automatically verified
    }
}
