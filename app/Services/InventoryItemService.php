<?php

namespace App\Services;

use App\Models\InventoryItem;
use Illuminate\Validation\ValidationException;

class InventoryItemService
{
    /**
     * Search inventory items by filters.
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchInventoryItems(array $filters)
    {
        // Validate min_price < max_price if both exist
        if (!empty($filters['min_price']) && !empty($filters['max_price'])) {
            if ($filters['min_price'] > $filters['max_price']) {
                throw ValidationException::withMessages([
                    'price' => 'Minimum price must be less than maximum price.'
                ]);
            }
        }

        //inventory item search query
        $query = InventoryItem::query();

        // by name
        if (!empty($filters['name'])) {
            $query->where('name', 'LIKE', '%' . $filters['name'] . '%');
        }

        // by price range
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->get();
    }
}
