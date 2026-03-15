<?php

namespace App\Models;

use App\Events\LowStockDetected;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = ['warehouse_id','inventory_item_id','quantity','user_id','status'];


    //To prevent stock quantity from reaching below 0
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($stock) {
            if ($stock->quantity < 0) {
                throw new \Exception('Quantity must always be greater than or equals zero.');
            }elseif($stock->quantity < 50){
                event(new LowStockDetected($stock));
            }
        });
    }

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class, 'inventory_item_id');
    }

    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'warehouse_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
