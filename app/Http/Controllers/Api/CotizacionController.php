<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CotizacionService;
use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    protected $cotizacionService;
    /**
     * Display a listing of the resource.
     */

    public function __construct(CotizacionService $cotizacionService)
    {
        $this->cotizacionService = $cotizacionService;
    }

    public function index()
    {
        return response()->json($this->cotizacionService->obtenerTodas(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'usuario_id' => 'nullable|exists:users,id',
            'tiempo_entrega_dias' => 'required|integer|min:1',
            'incluye_igv' => 'required|boolean',
            
            // Validamos que se puedan enviar márgenes dinámicos
            'porcentaje_margen_1' => 'nullable|numeric|min:0',
            'porcentaje_margen_2' => 'nullable|numeric|min:0',
            'porcentaje_margen_3' => 'nullable|numeric|min:0',

            'detalles' => 'required|array|min:1',
            'detalles.*.descripcion_elemento' => 'required|string|max:255',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.costo_unitario_proveedor' => 'required|numeric|min:0',
            'detalles.*.item_catalogo_id' => 'nullable|exists:items_catalogo,id',
        ]);

        // Incluimos los márgenes en los datos de la cabecera
        $datosCabecera = $request->only([
            'cliente_id', 'usuario_id', 'tiempo_entrega_dias', 'incluye_igv',
            'porcentaje_margen_1', 'porcentaje_margen_2', 'porcentaje_margen_3'
        ]);
        $detalles = $request->input('detalles');

        $cotizacion = $this->cotizacionService->crearCotizacion($datosCabecera, $detalles);

        return response()->json([
            'mensaje' => 'Cotización generada exitosamente con márgenes dinámicos',
            'data' => $cotizacion
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cotizacion = $this->cotizacionService->obtenerPorId($id);
        if (!$cotizacion) {
            return response()->json(['error' => 'Cotización no encontrada'], 404);
        }
        return response()->json($cotizacion, 200);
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
