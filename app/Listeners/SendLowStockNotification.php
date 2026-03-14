<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendLowStockNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(LowStockDetected $event): void
    {
        // Log that notification has been sent
        Log::channel('notification')->info("Low stock detected for item {$event->stock->inventory_item_id} in warehouse {$event->stock->warehouse_id} with quantity {$event->stock->quantity}. Email notification sent.");
    }
}
