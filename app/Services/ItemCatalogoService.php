<?php

namespace App\Services;

use App\Models\ItemCatalogo;
use App\Models\HistorialPrecioCatalogo;

class ItemCatalogoService
{
    public function obtenerTodos()
    {
        // Usamos eager loading (with) para que traiga también la información del proveedor dueño del material
        return ItemCatalogo::with('proveedor')->orderBy('id', 'desc')->get();
    }

    public function crear(array $datos)
    {
        return ItemCatalogo::create($datos);
    }

    public function obtenerPorId($id)
    {
        return ItemCatalogo::with('proveedor')->findOrFail($id);
    }

    public function actualizar($id, array $datos)
    {
        $item = ItemCatalogo::findOrFail($id);
        
        $costoAnterior = $item->costo_base;
        $costoNuevo = $datos['costo_base'] ?? $costoAnterior;

        // Actualizamos el registro principal
        $item->update($datos);

        // Si el costo base cambió, registramos la auditoría en el historial
        if ($costoAnterior != $costoNuevo) {
            HistorialPrecioCatalogo::create([
                'item_catalogo_id' => $item->id,
                'costo_anterior'   => $costoAnterior,
                'costo_nuevo'      => $costoNuevo,
                // 'usuario_id'    => auth()->id(), // Descomentar cuando tengas el login activo
            ]);
        }

        return $item;
    }

    public function eliminar($id)
    {
        $item = ItemCatalogo::findOrFail($id);
        $item->delete();
        return true;
    }

    public function obtenerHistorial($id)
    {
        // Traemos el historial de un ítem específico ordenado por fecha
        return HistorialPrecioCatalogo::where('item_catalogo_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}