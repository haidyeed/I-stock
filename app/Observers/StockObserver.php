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
        //check new stock level
        $this->lowStockDetector($stock);

    }

    private function lowStockDetector(Stock $stock){
        if($stock->isDirty('quantity') && $stock->quantity <= 50){ // I assumed that threshold is 50 
            event(new LowStockDetected($stock));

        }

    }
}
