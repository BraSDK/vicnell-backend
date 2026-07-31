<?php

namespace App\Services;

use App\Models\Cotizacion;
use App\Models\OrdenTrabajo;
use Illuminate\Support\Facades\DB;

class OrdenTrabajoService
{
    public function generarOrdenesDesdeCotizacion($cotizacionId)
    {
        return DB::transaction(function () use ($cotizacionId) {
            // 1. Buscar la cotización con sus detalles y los proveedores de sus ítems
            $cotizacion = Cotizacion::with('detalles.itemCatalogo')->find($cotizacionId);

            if (!$cotizacion) {
                throw new \Exception("Cotización no encontrada.");
            }

            // 2. Cambiar el estado de la cotización a aprobado
            $cotizacion->update(['estado' => 'aprobado']);

            // 3. Agrupar los detalles de la cotización por el 'proveedor_id'
            // Filtramos aquellos detalles que estén enlazados a un ítem real del catálogo
            $detallesAgrupados = $cotizacion->detalles->groupBy(function ($detalle) {
                return $detalle->itemCatalogo ? $detalle->itemCatalogo->proveedor_id : null;
            });

            $ordenesCreadas = [];

            // 4. Iterar sobre cada grupo de proveedor para armar su respectiva OT
            foreach ($detallesAgrupados as $proveedorId => $itemsDetalle) {
                // Si el elemento no tiene proveedor asignado (por ejemplo, un costo manual libre), lo saltamos o manejamos aparte
                if (!$proveedorId) continue;

                // Generar código correlativo único para la OT (Ej: OT-2026-0001)
                $añoActual = date('Y');
                $ultimoId = OrdenTrabajo::max('id') ?? 0;
                $codigoOT = 'OT-' . $añoActual . '-' . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

                // Crear la cabecera de la Orden de Trabajo
                $ordenTrabajo = OrdenTrabajo::create([
                    'cotizacion_id' => $cotizacion->id,
                    'proveedor_id' => $proveedorId,
                    'codigo_ot' => $codigoOT,
                    'estado_compra' => 'pendiente',
                    'total_costo_ot' => 0 // Se calculará sumando sus detalles abajo
                ]);

                $totalCostoOT = 0;

                // Insertar los detalles de esta OT específica
                foreach ($itemsDetalle as $detalleCot) {
                    $subtotalItem = $detalleCot->cantidad * $detalleCot->costo_unitario_proveedor;
                    $totalCostoOT += $subtotalItem;

                    $ordenTrabajo->detalles()->create([
                        'item_catalogo_id' => $detalleCot->item_catalogo_id,
                        'descripcion_item' => $detalleCot->descripcion_elementos ?? $detalleCot->descripcion_elemento,
                        'cantidad_pedida' => $detalleCot->cantidad,
                        'costo_unitario' => $detalleCot->costo_unitario_proveedor,
                        'subtotal' => $subtotalItem,
                    ]);
                }

                // Actualizar el costo total real de esta OT
                $ordenTrabajo->update(['total_costo_ot' => $totalCostoOT]);
                
                $ordenesCreadas[] = $ordenTrabajo->load('detalles');
            }

            return [
                'cotizacion_id' => $cotizacion->id,
                'nuevo_estado' => $cotizacion->estado,
                'ordenes_trabajo_generadas' => $ordenesCreadas
            ];
        });
    }

    public function listarOrdenes()
    {
        return OrdenTrabajo::with('proveedor', 'cotizacion.cliente')->latest()->get();
    }
}