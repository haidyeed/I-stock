<?php

use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('to_warehouse_id')->nullable()->constrained('warehouses')->cascadeOnDelete();

            $table->foreignIdFor(InventoryItem::class)->constrained()->cascadeOnDelete();
            // I assumed that stocks always will be integer units but this assumption may vary
            $table->integer('quantity')->default(0)->index(); 
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete(); 
            $table->enum('type', [ //I assumed thet these are all cases of stock moves but this assumption may vary
                'stock_added', //added from suppliers or new purchased
                'stock_transferred', //transferred between 2 warehouses
                'stock_picked', //picked by delivery heros or workers
                'stock_returned', //returned by delivery heros or workers
                'stock_damaged' //damaged 
            ])->default('stock_added')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
