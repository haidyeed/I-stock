<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class InventoryItem extends Model
{
        use HasFactory;

        protected $fillable = [
        'name',
        'sku',
        'price',
        'order',
        'status'
    ];

        protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('order', function (Builder $builder) {
            $builder->orderBy('inventory_items.id', 'desc');
        });
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'stocks', 'inventory_item_id', 'warehouse_id')->withPivot('quantity');
    }
}
