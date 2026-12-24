<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FormatoCorteService;
use Illuminate\Http\Request;

class FormatoCorteController extends Controller
{
    protected $formatoCorteService;

    public function __construct(FormatoCorteService $formatoCorteService)
    {
        $this->formatoCorteService = $formatoCorteService;
    }

    public function index(Request $request)
    {
        $tipo = $request->query('tipo');
        return response()->json($this->formatoCorteService->obtenerTodos($tipo), 200);
    }

    public function show($id)
    {
        return response()->json($this->formatoCorteService->obtenerPorId($id), 200);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'material_id' => 'nullable|exists:materiales,id',
            'servicio_id' => 'nullable|exists:servicios,id',
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|in:pliego,corte',
            'ancho' => 'required|numeric|min:0.1',
            'alto' => 'required|numeric|min:0.1',
            'precios' => 'nullable|array',
            'precios.*.unidad_medida' => 'required|string|max:50',
            'precios.*.cantidad' => 'required|numeric|min:0.01',
            'precios.*.precio' => 'required|numeric|min:0',
        ]);

        $formato = $this->formatoCorteService->crear($datosValidados);
        return response()->json($formato, 201);
    }

    public function update(Request $request, $id)
    {
        $datosValidados = $request->validate([
            'proveedor_id' => 'nullable|exists:proveedores,id',
            'material_id' => 'nullable|exists:materiales,id',
            'servicio_id' => 'nullable|exists:servicios,id',
            'nombre' => 'sometimes|required|string|max:150',
            'tipo' => 'sometimes|required|in:pliego,corte',
            'ancho' => 'sometimes|required|numeric|min:0.1',
            'alto' => 'sometimes|required|numeric|min:0.1',
            'precios' => 'nullable|array',
            'precios.*.unidad_medida' => 'required|string|max:50',
            'precios.*.cantidad' => 'required|numeric|min:0.01',
            'precios.*.precio' => 'required|numeric|min:0',
        ]);

        $formato = $this->formatoCorteService->actualizar($id, $datosValidados);
        return response()->json($formato, 200);
    }

    public function destroy($id)
    {
        $this->formatoCorteService->eliminar($id);
        return response()->json(['message' => 'Formato eliminado correctamente'], 200);
    }
}
