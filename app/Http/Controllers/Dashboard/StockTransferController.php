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

}
