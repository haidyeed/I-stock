<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryItem\StoreInventoryItemRequest;
use App\Http\Requests\InventoryItem\UpdateInventoryItemRequest;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use App\Services\InventoryItemService;

class InventoryItemController extends Controller
{
        // GET /api/inventoryItems    or   GET /api/inventoryItems/{id}
    /**
     * Display a listing of the resource. or a specific resource by id
     *
     */
    public function show($id = null)
    {
        $inventoryItems = $id ? InventoryItem::findOrFail($id) : InventoryItem::paginate(10, ['*'], 'inventoryitempage');
        return response()->json([ 'success' => true, 'data' => $inventoryItems]);
    }

        // POST /api/inventoryItems/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InventoryItem\StoreInventoryItemRequest  $request
     */
    public function store(StoreInventoryItemRequest $request)
    {
        try{
            $inventoryItem = InventoryItem::create($request->validated());
            return response()->json(['success' => "Inventory Item successfully created." ,'Inventory Item'=>$inventoryItem], 201);

        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to create Inventory Item.','message' => $e->getMessage()], 500);
        }
    }

        // PUT /api/inventoryItems/{id}
    /**
     * update the specified resource
     * @param  \App\Http\Requests\InventoryItem\UpdateInventoryItemRequest  $request
     * @param  int  $id
     */
    public function update(UpdateInventoryItemRequest $request, $id)
    {
        try{
            
            $inventoryItem = InventoryItem::findOrFail($id);

            $request->validate([
                'sku' => 'string|min:5|max:255|unique:inventory_items,sku,' . $id,
            ]);

            $inventoryItem->update($request->validated());
            return response()->json(['success' => "Inventory Item successfully updated." ,'Inventory Item'=>$inventoryItem], 200);
        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to update Inventory Item.','message' => $e->getMessage()], 500);
        }
    }

        // DELETE /api/inventoryItems/{id}
    /**
     * delete the specified resource
     * @param  int  $id
     */
    public function destroy($id)
    {
        try{
            
            $inventoryItem = InventoryItem::findOrFail($id);
            $inventoryItem->delete();
            return response()->json(['success' => true, 'message' => 'inventory Item deleted successfully'], 200);

        } catch (\Exception $e) {

            return response()->json(['error' => 'inventory item deletion failed', 'message' => $e->getMessage()], 400);

        }

    }

    // GET /api/inventoryItem/search?name=phone&max_price=1000&min_price=800
    public function search(Request $request){
        $filters = $request->only(['name', 'min_price', 'max_price']);

        try {

            $inventoryItemService = new inventoryItemService;
            $inventoryItems = $inventoryItemService->searchInventoryItems($filters);
            return response()->json(['message' => 'Inventory Items found','data' => $inventoryItems], 200);

        } catch (\Exception $e) {

            return response()->json(['error' => 'inventory item search failed', 'message' => $e->getMessage()], 400);
        
        }

    }
}
