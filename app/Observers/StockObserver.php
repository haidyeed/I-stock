<?php

namespace App\Observers;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class StockObserver
{
    public function created(Stock $stock)
    {
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
    }

    public function updated(Stock $stock)
    {
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
    }

    public function deleted(Stock $stock)
    {
        DB::table('cache')->where('key', 'like', '%stocks_page_%')->delete();
    }
}
