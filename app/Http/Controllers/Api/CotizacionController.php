<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CotizacionService;
use App\Services\OrdenTrabajoService;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    protected $cotizacionService;
    protected $ordenTrabajoService;
    /**
     * Display a listing of the resource.
     */

    public function __construct(CotizacionService $cotizacionService, OrdenTrabajoService $ordenTrabajoService)
    {
        $this->cotizacionService = $cotizacionService;
        $this->ordenTrabajoService = $ordenTrabajoService;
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
            'forma_pago' => 'nullable|string|max:100',
            'incluye_igv' => 'required|boolean',
            
            // Validamos que se puedan enviar márgenes dinámicos
            'porcentaje_margen_1' => 'nullable|numeric|min:0|max:99.99',
            'porcentaje_margen_2' => 'nullable|numeric|min:0|max:99.99',
            'porcentaje_margen_3' => 'nullable|numeric|min:0|max:99.99',

            'detalles' => 'required|array|min:1',
            'detalles.*.descripcion_elemento' => 'required|string|max:255',
            'detalles.*.formato' => 'nullable|string|max:150',
            'detalles.*.material' => 'nullable|string|max:150',
            'detalles.*.impresion' => 'nullable|string|max:150',
            'detalles.*.acabados' => 'nullable|string',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.unidad_medida' => 'nullable|string|max:30',
            'detalles.*.costo_unitario_proveedor' => 'required|numeric|min:0',
            'detalles.*.tipo_item' => 'required|in:medida_material,servicio,maquina',
            'detalles.*.item_id' => 'required|integer',
            'detalles.*.pdf_corte_personalizado' => 'nullable|string',
        ]);

        // Incluimos los márgenes en los datos de la cabecera
        $datosCabecera = $request->only([
            'cliente_id', 'usuario_id', 'tiempo_entrega_dias', 'forma_pago', 'incluye_igv',
            'porcentaje_margen_1', 'porcentaje_margen_2', 'porcentaje_margen_3',
        ]);
        $detalles = $request->input('detalles');

        $cotizacion = $this->cotizacionService->crearCotizacion($datosCabecera, $detalles);

        return response()->json([
            'mensaje' => 'Cotización generada exitosamente con márgenes dinámicos',
            'data' => $cotizacion
        ], 201);
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en_proceso,rechazado'
        ]);

        $cotizacion = $this->cotizacionService->obtenerPorId($id);
        
        if (!$cotizacion) {
            return response()->json(['mensaje' => 'Cotización no encontrada'], 404);
        }

        $cotizacion->update(['estado' => $request->estado]);

        // 🔥 LÓGICA MÁGICA: Si el nuevo estado es 'en_proceso', generamos las OTs automáticamente
        $ordenes = [];
        if ($request->estado === 'en_proceso') {
            try {
                // El servicio se encarga de agrupar todo y emitir las OTs por proveedor
                $ordenes = $this->ordenTrabajoService->generarOrdenesDesdeCotizacion($cotizacion->id);
            } catch (\Exception $e) {
                // Si ya estaban generadas o hubo un error, lo registramos pero no bloqueamos
                Log::warning('OT Generación: ' . $e->getMessage());
            }
        }

        return response()->json([
            'mensaje' => 'Estado actualizado correctamente', 
            'data' => $cotizacion,
            'ordenes_generadas' => $ordenes
        ], 200);
    }

    public function descargarPdf($id)
    {
        $cotizacion = $this->cotizacionService->obtenerPorId($id);

        if (!$cotizacion) {
            return response()->json(['mensaje' => 'Cotización no encontrada'], 404);
        }

        // Cargamos la vista Blade y le pasamos los datos
        $pdf = Pdf::loadView('cotizaciones.pdf', compact('cotizacion'));
        
        // Retornamos el PDF para que el navegador lo descargue o lo previsualice
        return $pdf->stream('Cotizacion_' . $cotizacion->codigo_cotizacion . '.pdf');
    }

    public function cambiarMargen(Request $request, $id)
    {
        $request->validate([
            'margen_aplicado' => 'required|in:1,2,3'
        ]);

        $cotizacion = $this->cotizacionService->obtenerPorId($id);
        
        if (!$cotizacion) {
            return response()->json(['mensaje' => 'Cotización no encontrada'], 404);
        }

        $cotizacion->update(['margen_aplicado' => $request->margen_aplicado]);

        return response()->json([
            'mensaje' => 'Margen de cotización actualizado. El PDF reflejará los nuevos precios.',
            'data' => $cotizacion
        ], 200);
    }

    public function subirPdfCortePersonalizado(Request $request)
    {
        $request->validate([
            'archivo_pdf' => 'required|file|mimes:pdf|max:5120' // Max 5MB
        ]);

        // Guardamos el archivo en la carpeta storage/app/public/cortes_personalizados
        $path = $request->file('archivo_pdf')->store('cortes_personalizados', 'public');

        return response()->json([
            'mensaje' => 'Plano de corte subido con éxito',
            'ruta' => $path, // Ej: cortes_personalizados/xZy12...pdf
            'url_completa' => asset('storage/' . $path) // Para poder previsualizarlo en React
        ], 200);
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
