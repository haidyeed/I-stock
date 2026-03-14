<?php

namespace App\Observers;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use App\Events\LowStockDetected;

class StockObserver
{
    public function created(Stock $stock)
    {
        //clear old cache
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
        //create stock transfer (added)
        DB::table('stock_transfers')->insert([
            'from_warehouse_id' => $stock->warehouse_id,
            'inventory_item_id' => $stock->inventory_item_id,
            'quantity' => $stock->quantity,
            'user_id' => $stock->user_id,
            'type' => 'stock_added',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //check new stock level
        $this->lowStockDetector($stock);
    }

    public function updated(Stock $stock)
    {
        //clear old cache
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
        //check new stock level
        $this->lowStockDetector($stock);

    }

    public function deleted(Stock $stock)
    {
        //clear old cache
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
        //create stock transfer (damaged)
        DB::table('stock_transfers')->insert([
            'from_warehouse_id' => $stock->warehouse_id,
            'inventory_item_id' => $stock->inventory_item_id,
            'quantity' => $stock->quantity,
            'user_id' => $stock->user_id,
            'type' => 'stock_damaged',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        //check new stock level
        $this->lowStockDetector($stock);

    }

    private function lowStockDetector(Stock $stock){
        if($stock->isDirty('quantity') && $stock->quantity <= 50){ // I assumed that threshold is 50 
            event(new LowStockDetected($stock));

        }

    }
}
