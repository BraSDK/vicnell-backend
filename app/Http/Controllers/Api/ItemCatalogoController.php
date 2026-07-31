<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ItemCatalogoService;
use Illuminate\Http\Request;

class ItemCatalogoController extends Controller
{
    protected $itemService;

    public function __construct(ItemCatalogoService $itemService)
    {
        $this->itemService = $itemService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cargamos la relación 'proveedor' para mostrar su razón social
        return response()->json(['data' => $this->itemService->obtenerTodos()], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'proveedor_id'  => 'required|exists:proveedores,id',
            'nombre'        => 'required|string|max:255',
            'tipo'          => 'required|in:material,servicio',
            'unidad_medida' => 'required|string|max:50',
            'costo_base'    => 'required|numeric|min:0',
        ]);

        $item = $this->itemService->crear($datosValidados);
        
        return response()->json(['mensaje' => 'Ítem registrado con éxito', 'data' => $item], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = $this->itemService->obtenerPorId($id);
        return response()->json(['data' => $item], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datosValidados = $request->validate([
            'proveedor_id'  => 'required|exists:proveedores,id',
            'nombre'        => 'required|string|max:255',
            'tipo'          => 'required|in:material,servicio',
            'unidad_medida' => 'required|string|max:50',
            'costo_base'    => 'required|numeric|min:0',
        ]);

        $item = $this->itemService->actualizar($id, $datosValidados);
        
        return response()->json(['mensaje' => 'Ítem actualizado con éxito', 'data' => $item], 200);
    }

    /**
     * Historial específico de un ítem (Opcional, para el botón "Ver Historial" en React)
     */
    public function historial(string $id)
    {
        $historial = $this->itemService->obtenerHistorial($id);
        return response()->json(['data' => $historial], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->itemService->eliminar($id);
        return response()->json(['mensaje' => 'Ítem eliminado con éxito'], 200);
    }
}
