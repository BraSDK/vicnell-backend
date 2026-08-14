<?php

namespace App\Services;

use App\Models\Maquina;

class MaquinaService
{
    public function obtenerTodas()
    {
        // Traemos la máquina junto con su proveedor asociado
        return Maquina::with('proveedor')->orderBy('nombre', 'asc')->get();
    }

    public function obtenerPorId($id)
    {
        return Maquina::with('proveedor')->findOrFail($id);
    }

    public function crear(array $datos)
    {
        return Maquina::create($datos);
    }

    public function actualizar($id, array $datos)
    {
        $maquina = Maquina::findOrFail($id);
        $maquina->update($datos);
        
        return $maquina;
    }

    public function eliminar($id)
    {
        $maquina = Maquina::findOrFail($id);
        $maquina->delete();
        
        return true;
    }
}