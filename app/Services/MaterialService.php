<?php

namespace App\Services;

use App\Models\Material;

class MaterialService
{
    public function obtenerTodos()
    {
        // Traemos el material junto a su tipo para mostrarlo en el frontend
        return Material::with('tipo')->orderBy('nombre', 'asc')->get();
    }

    public function crear(array $datos)
    {
        return Material::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $material = Material::findOrFail($id);
        $material->update($datos);
        return $material;
    }

    public function eliminar($id)
    {
        $material = Material::findOrFail($id);
        $material->delete();
        return true;
    }
}