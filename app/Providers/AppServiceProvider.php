<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Stock;
use App\Models\StockTransfer;
use App\Observers\StockObserver;
use App\Observers\StockTransferObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Stock::observe(StockObserver::class);
        StockTransfer::observe(StockTransferObserver::class);

    }
}
