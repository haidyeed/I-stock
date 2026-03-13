<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class, 'inventory_item_id');
    }

    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'warehouse_id');
    }

}
