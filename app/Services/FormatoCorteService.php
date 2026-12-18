<?php

namespace App\Services;

use App\Models\FormatoCorte;

class FormatoCorteService
{
    public function obtenerTodos(?string $tipo = null)
    {
        return FormatoCorte::when($tipo, fn($query) => $query->where('tipo', $tipo))
            ->orderBy('nombre', 'asc')
            ->get();
    }

    public function crear(array $datos)
    {
        return FormatoCorte::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $formato = FormatoCorte::findOrFail($id);
        $formato->update($datos);

        return $formato;
    }

    public function eliminar($id)
    {
        $formato = FormatoCorte::findOrFail($id);
        $formato->delete();

        return true;
    }
}