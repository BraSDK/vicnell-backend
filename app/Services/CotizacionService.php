<?php

namespace App\Services;

use App\Models\Cotizacion;
use App\Models\CotizacionDetalle;
use Illuminate\Support\Facades\DB;

class CotizacionService
{
    public function crearCotizacion(array $datosCabecera, array $detalles)
    {
        return DB::transaction(function () use ($datosCabecera, $detalles) {
            
            $totalCostoBase = 0;

            // 1. Calcular subtotales de los proveedores
            foreach ($detalles as $index => $detalle) {
                $subtotal = $detalle['cantidad'] * $detalle['costo_unitario_proveedor'];
                $detalles[$index]['subtotal_proveedor'] = $subtotal;
                $totalCostoBase += $subtotal;
            }

            // 2. Extraer u otorgar márgenes por defecto de forma dinámica
            $m1 = $datosCabecera['porcentaje_margen_1'] ?? 33.00;
            $m2 = $datosCabecera['porcentaje_margen_2'] ?? 38.00;
            $m3 = $datosCabecera['porcentaje_margen_3'] ?? 43.00;

            // Matematica dinámica: Costo Base * (1 + (Porcentaje / 100))
            $total1 = $m1 < 100 ? $totalCostoBase / (1 - ($m1 / 100)) : 0;
            $total2 = $m2 < 100 ? $totalCostoBase / (1 - ($m2 / 100)) : 0;
            $total3 = $m3 < 100 ? $totalCostoBase / (1 - ($m3 / 100)) : 0;

            // 3. Generar código correlativo de cotización
            $añoActual = date('Y');
            $ultimoId = Cotizacion::max('id') ?? 0;
            $codigo = 'COT-' . $añoActual . '-' . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

            // 4. Guardar la cabecera con el registro de qué porcentaje se aplicó
            $cotizacion = Cotizacion::create([
                'codigo_cotizacion' => $codigo,
                'cliente_id' => $datosCabecera['cliente_id'],
                'usuario_id' => $datosCabecera['usuario_id'] ?? null,
                'tiempo_entrega_dias' => $datosCabecera['tiempo_entrega_dias'],
                'forma_pago' => $datosCabecera['forma_pago'] ?? null,
                'incluye_igv' => $datosCabecera['incluye_igv'] ?? false,
                'estado' => 'pendiente',
                'total_costo_base' => $totalCostoBase,
                
                'porcentaje_margen_1' => $m1,
                'total_margen_1' => $total1,

                'porcentaje_margen_2' => $m2,
                'total_margen_2' => $total2,

                'porcentaje_margen_3' => $m3,
                'total_margen_3' => $total3,
            ]);

            // 5. Guardar los detalles asociados
            foreach ($detalles as $detalle) {
                $cotizacion->detalles()->create($detalle);
            }

            return $cotizacion->load('detalles', 'cliente', 'usuario');
        });
    }

    public function obtenerTodas()
    {
        return Cotizacion::with('cliente', 'usuario', 'detalles')->latest()->get();
    }

    public function obtenerPorId($id)
    {
        return Cotizacion::with('detalles', 'cliente', 'usuario')->find($id);
    }
}