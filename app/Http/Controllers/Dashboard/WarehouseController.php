<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warehouse\StoreWarehouseRequest;
use App\Http\Requests\Warehouse\UpdateWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
        // GET /api/warehouses    or   GET /api/warehouses/{id}
    /**
     * Display a listing of the resource. or a specific resource by id
     *
     */
    public function show($id = null)
    {
        $warehouses = $id ? Warehouse::findOrFail($id) : Warehouse::paginate(10, ['*'], 'warehousepage');
        return response()->json([ 'success' => true, 'data' => $warehouses]);
    }

        // POST /api/warehouses/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Warehouse\StoreWarehouseRequest  $request
     */
    public function store(StoreWarehouseRequest $request)
    {
        try{
            $warehouse = Warehouse::create($request->validated());
            return response()->json(['success' => "Warehouse successfully created." ,'Warehouse'=>$warehouse], 201);

        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to create Warehouse.','message' => $e->getMessage()], 500);
        }
    }

        // PUT /api/warehouses/{id}
    /**
     * update the specified resource
     * @param  \App\Http\Requests\Warehouse\UpdateWarehouseRequest  $request
     * @param  int  $id
     */
    public function update(UpdateWarehouseRequest $request, $id)
    {
        try{
            
            $warehouse = Warehouse::findOrFail($id);

            $request->validate([
                'name' => [
                    'required','min:5','max:255',
                    Rule::unique('warehouses')
                        ->where(fn($query) => $query->where('location', $request->location))
                        ->ignore($id),
                ],
                'location' => 'required|min:5|max:500',
            ]);
            
            $warehouse->update($request->validated());
            return response()->json(['success' => "Warehouse successfully updated." ,'Warehouse'=>$warehouse], 200);
        }catch(\Exception $e){

            return response()->json(['error'   => 'Failed to update Warehouse.','message' => $e->getMessage()], 500);
        }
    }

        // DELETE /api/warehouses/{id}
    /**
     * delete the specified resource
     * @param  int  $id
     */
    public function destroy($id)
    {
        try{
            
            $warehouse = Warehouse::findOrFail($id);
            $warehouse->delete();
            return response()->json(['success' => true, 'message' => 'warehouse deleted successfully'], 200);

        } catch (\Exception $e) {

            return response()->json(['error' => 'warehouse deletion failed', 'message' => $e->getMessage()], 400);

        }

    }
}
