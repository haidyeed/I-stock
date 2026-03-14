<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = ['name','location','status','order'];


    protected static function boot()
    {
        parent::boot();

        //ordering the warehouses desc by id
        static::addGlobalScope('order', function (Builder $builder) {
            $builder->orderBy('id', 'desc');
        });

    }

    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'stocks', 'warehouse_id', 'inventory_item_id')->withPivot('quantity');
    }

}
