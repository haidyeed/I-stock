<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StoreStockTransferRequest;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\Auth;

class StockTransferController extends Controller
{
        // GET /api/stock-transfers    or   GET /api/stock-transfers/{id}
    /**
     * Display a listing of the resource. or a specific resource by id
     *
     */
    public function show($id = null)
    {        
        $stockTransfers = $id ? StockTransfer::with(['fromWarehouse', 'toWarehouse', 'inventoryItem', 'user'])->findOrFail($id) : StockTransfer::with(['fromWarehouse', 'toWarehouse', 'inventoryItem', 'user'])->paginate(10, ['*'], 'stocktransferpage');
        return response()->json([ 'success' => true, 'data' => $stockTransfers]);
    }

        // POST /api/stock-transfers/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Stock\StoreStockTransferRequest  $request
     */
    public function store(StoreStockTransferRequest $request)
    {
        try{
            $validated = $request->validated();
            $validated['user_id'] = Auth::id();

            $stockTransfer = StockTransfer::create($validated);
            return response()->json(['success' => "Stock Transfer successfully created." ,'Stock Transfer'=>$stockTransfer], 201);

        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to create Stock Transfer.','message' => $e->getMessage()], 500);
        }
    }

    //TODO:: a daily scheduled task for reporting if there is any conflicts between stock transfers calculations and stocks quantity
            //by comparing quantity of each inventory_item_id in warehouse_id coming from stock transfers calculation (sum quantity according to type)
            //and the quantity value of this  inventory_item_id in warehouse_id coming from the stocks table
            //and if any change is found report it in a reports table listing user_id, warehouse_id , inventory_item_id, calculated_quantity, stock quantity at specific time (reported_at)
            //this background daily task will helped in tracking any changes and handling any uncertain situation that may happen.

}
