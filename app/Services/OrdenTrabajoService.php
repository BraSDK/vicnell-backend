<?php

namespace App\Services;

use App\Models\Cotizacion;
use App\Models\OrdenTrabajo;
use App\Models\OrdenTrabajoDetalle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class OrdenTrabajoService
{

    public function boot(): void
    {
        // 2. Definir el mapa polimórfico
        Relation::enforceMorphMap([
            'medida_material' => 'App\Models\MedidaMaterial',
            'servicio'        => 'App\Models\Servicio', // Asumiendo que tu modelo se llama Servicio
        ]);
    }

    public function generarOrdenesDesdeCotizacion($cotizacionId)
    {
        return DB::transaction(function () use ($cotizacionId) {
            
            // 1. Cargamos la cotización con sus detalles y su relación polimórfica (item)
            $cotizacion = Cotizacion::with('detalles.item')->find($cotizacionId);

            if (!$cotizacion) {
                throw new \Exception("Cotización no encontrada.");
            }

            if (OrdenTrabajo::where('cotizacion_id', $cotizacion->id)->exists()) {
                throw new \Exception("Las Órdenes de Trabajo ya fueron generadas.");
            }

            $cotizacion->update(['estado' => 'en_proceso']);

            // 2. Agrupamos por proveedor. Como ya está el MorphMap en AppServiceProvider, 
            // $detalle->item será MedidaMaterial o Servicio correctamente.
            $detallesAgrupados = $cotizacion->detalles->groupBy(function ($detalle) {
                return $detalle->item ? $detalle->item->proveedor_id : null;
            });

            $ordenesCreadas = [];
            $añoActual = date('Y');
            $ultimoId = OrdenTrabajo::max('id') ?? 0;

            // 3. Iterar sobre cada proveedor
            foreach ($detallesAgrupados as $proveedorId => $itemsDetalle) {
                // Si algún detalle no tiene proveedor (ej. un error de data), lo ignora
                if (!$proveedorId) continue;

                $ultimoId++;
                $codigoOT = 'OT-' . $añoActual . '-' . str_pad($ultimoId, 4, '0', STR_PAD_LEFT);

                // Crear cabecera OT
                $ordenTrabajo = OrdenTrabajo::create([
                    'cotizacion_id' => $cotizacion->id,
                    'proveedor_id' => $proveedorId,
                    'codigo_ot' => $codigoOT,
                    'estado_compra' => 'pendiente',
                    'total_costo_ot' => 0 
                ]);

                $totalCostoOT = 0;

                // 4. Crear los detalles de la Orden de Trabajo
                foreach ($itemsDetalle as $detalleCot) {
                    $subtotalItem = $detalleCot->cantidad * $detalleCot->costo_unitario_proveedor;
                    $totalCostoOT += $subtotalItem;

                    $ordenTrabajo->detalles()->create([
                        'tipo_item' => $detalleCot->tipo_item,       // 'medida_material' o 'servicio'
                        'item_id' => $detalleCot->item_id,           // ID respectivo
                        'descripcion_item' => $detalleCot->descripcion_elemento,
                        'cantidad_pedida' => $detalleCot->cantidad,
                        'costo_unitario' => $detalleCot->costo_unitario_proveedor,
                        'subtotal' => $subtotalItem,
                    ]);
                }

                // Actualizamos el total de la cabecera
                $ordenTrabajo->update(['total_costo_ot' => $totalCostoOT]);
                $ordenesCreadas[] = $ordenTrabajo->load('detalles');
            }

            return $ordenesCreadas;
        });
    }

    public function listarOrdenes($cotizacionId = null)
    {
        $query = OrdenTrabajo::with('proveedor', 'cotizacion.cliente', 'detalles');
        
        if ($cotizacionId) {
            $query->where('cotizacion_id', $cotizacionId);
        }
        
        return $query->latest()->get();
    }

    public function listarCotizacionesConOrdenesPaginado(int $perPage = 20)
    {
        return Cotizacion::with([
            'cliente',
            'ordenesTrabajo.proveedor',
            'ordenesTrabajo.detalles',
        ])
        ->whereHas('ordenesTrabajo')
        ->latest()
        ->paginate($perPage);
    }

    public function actualizarEntregaDetalle($detalleId, string $estadoEntrega)
    {
        $detalle = OrdenTrabajoDetalle::find($detalleId);

        if (!$detalle) {
            throw new \Exception('Detalle de orden no encontrado.');
        }

        $detalle->update([
            'estado_entrega' => $estadoEntrega,
            'fecha_entrega' => $estadoEntrega === 'entregado' ? now() : null,
        ]);

        return OrdenTrabajo::with('proveedor', 'cotizacion.cliente', 'detalles')
            ->find($detalle->orden_trabajo_id);
    }
}