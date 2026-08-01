<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrdenTrabajoService;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{
    protected $ordenTrabajoService;
    /**
     * Display a listing of the resource.
     */

    public function __construct(OrdenTrabajoService $ordenTrabajoService)
    {
        $this->ordenTrabajoService = $ordenTrabajoService;
    }

    public function index(Request $request)
    {
        return response()->json($this->ordenTrabajoService->listarOrdenes($request->cotizacion_id), 200);
    }

    public function generarDesdeCotizacion(Request $request)
    {
        $request->validate([
            'cotizacion_id' => 'required|exists:cotizaciones,id'
        ]);

        try {
            $resultado = $this->ordenTrabajoService->generarOrdenesDesdeCotizacion($request->cotizacion_id);
            return response()->json([
                'mensaje' => 'Cotización aprobada y Órdenes de Trabajo divididas con éxito',
                'data' => $resultado
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function actualizarEstado(Request $request, $id)
    {
        $request->validate([
            // Validamos que solo acepte estos estados. Ajusta si manejas otros.
            'estado_compra' => 'required|in:pendiente,pagado,cancelado'
        ]);

        $ordenTrabajo = \App\Models\OrdenTrabajo::find($id);

        if (!$ordenTrabajo) {
            return response()->json(['mensaje' => 'Orden de trabajo no encontrada'], 404);
        }

        $ordenTrabajo->update([
            'estado_compra' => $request->estado_compra
        ]);

        return response()->json([
            'mensaje' => 'Estado de la orden actualizado correctamente',
            'data' => $ordenTrabajo
        ], 200);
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
