<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stock\StoreStockRequest;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class StockController extends Controller
{
        // GET /api/stocks    or   GET /api/stocks/{id}
    /**
     * Display a listing of the resource. or a specific resource by id
     *
     */
    public function show($id = null)
    {        
        if($id){
            $stocks = Stock::findOrFail($id);
            return response()->json([ 'success' => true, 'data' => $stocks]);
        }
        
        $cacheKey = "stocks_page_" . request()->query('stockpage', 1);
        $stocks = Cache::remember($cacheKey, 600, function () {
            return Stock::paginate(10, ['*'], 'stockpage');
        });
        
        return response()->json([ 'success' => true, 'data' => $stocks]);
    }

        // POST /api/stocks/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Stock\StoreStockRequest  $request
     */
    public function store(StoreStockRequest $request)
    {
        try{
            $validated = $request->validated();
            $validated['user_id'] = Auth::id();

            $stock = Stock::create($validated);
            return response()->json(['success' => "Stock successfully created." ,'Stock'=>$stock], 201);

        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to create Stock.','message' => $e->getMessage()], 500);
        }
    }


        // DELETE /api/stocks/{id}
    /**
     * delete the specified resource
     * @param  int  $id
     */
    public function destroy($id)
    {
        try{
            
            $stock = Stock::findOrFail($id);
            $stock->delete();
            return response()->json(['success' => true, 'message' => 'stock deleted successfully'], 200);

        } catch (\Exception $e) {

            return response()->json(['error' => 'stock deletion failed', 'message' => $e->getMessage()], 400);

        }

    }
}
