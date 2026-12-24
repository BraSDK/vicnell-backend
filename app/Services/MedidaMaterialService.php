<?php

namespace App\Services;

use App\Models\MedidaMaterial;
use App\Models\HistorialPrecio;

class MedidaMaterialService
{
    public function obtenerTodos()
    {
        // Traemos toda la jerarquía: Medida -> Material -> Tipo, y su Proveedor
        return MedidaMaterial::with(['material.tipo', 'proveedor', 'maquina'])
            ->orderBy('id', 'desc')
            ->get();
    }

    public function crear(array $datos)
    {
        return MedidaMaterial::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $medida = MedidaMaterial::findOrFail($id);
        $medida->update($datos);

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