<?php

namespace App\Http\Controllers\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use App\Http\Requests\Catalogos\StoreProveedorRequest;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Proveedor::all(), 200);
    }

    /**
     * Store a newly created resource.
     */
    public function store(StoreProveedorRequest $request)
    {
        $proveedor = Proveedor::create($request->validated());
        return response()->json($proveedor, 201);
    }

    /**
     * Update the specified resource.
     */
    public function update(StoreProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());
        return response()->json($proveedor, 200);
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();
        return response()->json(null, 204);
    }
}
