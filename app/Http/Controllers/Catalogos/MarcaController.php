<?php

namespace App\Http\Controllers\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Http\Requests\Catalogos\StoreMarcaRequest;
use Illuminate\Http\JsonResponse;

class MarcaController extends Controller
{
    public function index(): JsonResponse
    {
        $marcas = Marca::all();
        return response()->json($marcas, 200);
    }

    public function store(StoreMarcaRequest $request): JsonResponse
    {
        $marca = Marca::create($request->validated());
        return response()->json($marca, 201);
    }

    public function update(StoreMarcaRequest $request, Marca $marca): JsonResponse
    {
        $marca->update($request->validated());
        return response()->json($marca, 200);
    }

    public function destroy(Marca $marca): JsonResponse
    {
        $marca->delete();
        return response()->json(null, 204);
    }
}
