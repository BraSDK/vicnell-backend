<?php

namespace App\Services;

use App\Models\TipoMaterial;

class TipoMaterialService
{
    public function obtenerTodos()
    {
        return TipoMaterial::orderBy('nombre', 'asc')->get();
    }

    public function crear(array $datos)
    {
        return TipoMaterial::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $tipo = TipoMaterial::findOrFail($id);
        $tipo->update($datos);
        return $tipo;
    }

    public function eliminar($id)
    {
        $tipo = TipoMaterial::findOrFail($id);
        $tipo->delete();
        return true;
    }
}