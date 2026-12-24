<?php

namespace App\Services;

use App\Models\Servicio;
use App\Models\HistorialPrecio;

class ServicioService
{
    public function obtenerTodos()
    {
        // Traemos el servicio con el nombre del proveedor
        return Servicio::with('proveedor')->orderBy('id', 'desc')->get();
    }

    public function crear(array $datos)
    {
        return Servicio::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->update($datos);

        return $servicio;
    }

    public function eliminar($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();
        return true;
    }

    public function obtenerHistorial($id)
    {
        return HistorialPrecio::where('tipo_item', 'servicio')
            ->where('item_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}