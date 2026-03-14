<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Events\LowStockDetected;
use App\Listeners\SendLowStockNotification;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    protected $listen = [
        LowStockDetected::class => [
            SendLowStockNotification::class,
        ],
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
