<?php

namespace App\Observers;

use App\Models\Stock;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockTransferObserver
{
    public function creating(StockTransfer $stockTransfer)
    {
    DB::beginTransaction();
        try{
            $fromWarehouseId = $stockTransfer->from_warehouse_id;
            $toWarehouseId   = $stockTransfer->to_warehouse_id;

            switch ($stockTransfer->type) {
                case 'stock_added':
                    // Increase stock in the source warehouse
                    $this->stockIncrease($stockTransfer, $fromWarehouseId);
                    break;

                case 'stock_transferred':
                    // Increase stock in the source warehouse
                    // Decrease stock in the destination warehouse
                    $this->stockDecrease($stockTransfer, $fromWarehouseId);
                    if ($toWarehouseId) {
                        $this->stockIncrease($stockTransfer, $toWarehouseId);
                    }else{
                        throw new \InvalidArgumentException("Unknown stock destination: {$toWarehouseId}");
                    }
                    break;

                case 'stock_picked':
                    // Decrease stock in the source warehouse
                    $this->stockDecrease($stockTransfer, $fromWarehouseId);
                    break;

                case 'stock_returned':
                    // Increase stock in the source warehouse
                    $this->stockIncrease($stockTransfer, $fromWarehouseId);
                    break;

                case 'stock_damaged':
                    // Decrease stock in the source warehouse
                    $this->stockDecrease($stockTransfer, $fromWarehouseId);
                    break;

                default:
                    throw new \InvalidArgumentException("Unknown stock transfer type: {$stockTransfer->type}");
            }
        DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e; // rethrow so controller/handler can catch it
        }    
    }

    private function stockIncrease(StockTransfer $stockTransfer,$warehouseId){
        $stock = Stock::firstOrNew([
            'warehouse_id'      => $warehouseId,
            'inventory_item_id' => $stockTransfer->inventory_item_id,
        ]);

        // If it's a new record, initialize quantity and user
        if (! $stock->exists) {
            $stock->quantity = 0;
            $stock->user_id   = Auth::id();
        }

        $stock->quantity += $stockTransfer->quantity;
        $stock->save();
    }

    private function stockDecrease(StockTransfer $stockTransfer,$warehouseId){
        // if no stock record exists fail
        $stock = Stock::where([
            'warehouse_id'      => $warehouseId,
            'inventory_item_id' => $stockTransfer->inventory_item_id,
        ])->firstOrFail();

        // Calculate new quantity to prevent negative values
        $newQuantity = $stock->quantity - $stockTransfer->quantity;

        // Prevent going below zero
        if ($newQuantity < 0) {
            throw new \Exception("Stock quantity cannot go below zero.");
        }

        $stock->quantity = $newQuantity;
        $stock->save();
    }
}
