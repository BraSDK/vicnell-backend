<?php

namespace App\Services;

use App\Models\Inventario;
use App\Models\MovimientoInventario;
use App\Models\OrdenTrabajo;
use Illuminate\Support\Facades\DB;

class InventarioService
{
    /**
     * Registrar un movimiento individual en el Kárdex y actualizar el stock.
     */
    public function registrarMovimiento(int $itemId, string $tipo, int $cantidad, string $motivo, ?int $usuarioId = null)
    {
        return DB::transaction(function () use ($itemId, $tipo, $cantidad, $motivo, $usuarioId) {
            
            // 1. Buscar o crear el registro de stock para el ítem
            $inventario = Inventario::firstOrCreate(
                ['item_catalogo_id' => $itemId],
                ['stock_actual' => 0, 'stock_minimo' => 10]
            );

            // 2. Modificar el stock dependiendo del tipo de movimiento
            if ($tipo === 'ingreso') {
                $inventario->stock_actual += $cantidad;
            } elseif ($tipo === 'salida') {
                $inventario->stock_actual -= $cantidad;
            }
            $inventario->save();

            // 3. Crear la fila en el historial (Kárdex)
            return MovimientoInventario::create([
                'item_catalogo_id' => $itemId,
                'usuario_id' => $usuarioId,
                'tipo_movimiento' => $tipo,
                'cantidad' => $cantidad,
                'motivo' => $motivo
            ]);
        });
    }

    /**
     * Automatización: Al pagar o recibir una Orden de Trabajo, se inyectan los insumos al almacén.
     */
    public function procesarIngresoPorOrdenTrabajo(int $ordenTrabajoId, ?int $usuarioId = null)
    {
        return DB::transaction(function () use ($ordenTrabajoId, $usuarioId) {
            $ot = OrdenTrabajo::with('detalles')->find($ordenTrabajoId);

            if (!$ot) {
                throw new \Exception("Orden de Trabajo no encontrada.");
            }

            if ($ot->estado_compra === 'pagado') {
                throw new \Exception("Esta Orden de Trabajo ya fue ingresada al inventario previamente.");
            }

            // Actualizamos el estado de la compra de la OT
            $ot->update(['estado_compra' => 'pagado']);

            // Recorremos los artículos comprados para ingresarlos al stock
            foreach ($ot->detalles as $detalle) {
                if ($detalle->item_catalogo_id) {
                    $this->registrarMovimiento(
                        $detalle->item_catalogo_id,
                        'ingreso',
                        $detalle->cantidad_pedida,
                        "Ingreso automático desde Orden de Trabajo: " . $ot->codigo_ot,
                        $usuarioId
                    );
                }
            }

            return $ot->load('detalles');
        });
    }

    public function obtenerStockActual()
    {
        return Inventario::with('itemCatalogo.proveedor')->get();
    }

    public function obtenerKardex()
    {
        return MovimientoInventario::with('itemCatalogo', 'usuario')->latest()->get();
    }
}