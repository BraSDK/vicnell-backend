<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\InventarioService;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $inventarioService;

    public function __construct(InventarioService $inventarioService)
    {
        $this->inventarioService = $inventarioService;
    }

    public function index()
    {
        return response()->json($this->inventarioService->obtenerStockActual(), 200);
    }

    // GET: /api/inventario/kardex
    public function kardex()
    {
        return response()->json($this->inventarioService->obtenerKardex(), 200);
    }

    // POST: /api/inventario/movimiento-manual
    public function movimientoManual(Request $request)
    {
        $request->validate([
            'item_catalogo_id' => 'required|exists:item_catalogos,id',
            'tipo_movimiento' => 'required|in:ingreso,salida',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:255'
        ]);

        $movimiento = $this->inventarioService->registrarMovimiento(
            $request->item_catalogo_id,
            $request->tipo_movimiento,
            $request->cantidad,
            $request->motivo,
            $request->usuario_id ?? null
        );

        return response()->json([
            'mensaje' => 'Movimiento de inventario registrado con éxito.',
            'data' => $movimiento
        ], 201);
    }

    // POST: /api/inventario/procesar-ot
    public function procesarOrden(Request $request)
    {
        $request->validate([
            'orden_trabajo_id' => 'required|exists:orden_trabajos,id'
        ]);

        try {
            $ot = $this->inventarioService->procesarIngresoPorOrdenTrabajo($request->orden_trabajo_id, $request->usuario_id ?? null);
            return response()->json([
                'mensaje' => 'Inventario actualizado e insumos cargados exitosamente.',
                'data' => $ot
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
