<?php

namespace App\Services;

use App\Models\MedidaMaterial;
use App\Models\HistorialPrecio;

class MedidaMaterialService
{
    public function obtenerTodos()
    {
        // Traemos toda la jerarquía: Medida -> Material -> Tipo, y su Proveedor
        return MedidaMaterial::with(['material.tipo', 'proveedor'])->orderBy('id', 'desc')->get();
    }

    public function crear(array $datos)
    {
        return MedidaMaterial::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $medida = MedidaMaterial::findOrFail($id);
        $costoAnterior = $medida->costo_base;
        
        $medida->update($datos);

        // Disparador del Historial Polimórfico
        if (isset($datos['costo_base']) && $costoAnterior != $datos['costo_base']) {
            HistorialPrecio::create([
                'tipo_item'      => 'medida_material', // El enum exacto de tu migración
                'item_id'        => $medida->id,
                'costo_anterior' => $costoAnterior,
                'costo_nuevo'    => $datos['costo_base'],
                // 'usuario_id'  => auth()->id(),
            ]);
        }

        return $medida;
    }

    public function eliminar($id)
    {
        $medida = MedidaMaterial::findOrFail($id);
        $medida->delete();
        return true;
    }

    public function obtenerHistorial($id)
    {
        return HistorialPrecio::where('tipo_item', 'medida_material')
            ->where('item_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}