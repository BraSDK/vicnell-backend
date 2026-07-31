<?php

namespace App\Services;

use App\Models\Proveedor;

class ProveedorService
{
    public function obtenerTodos()
    {
        return Proveedor::all();
    }

    public function crear(array $datos)
    {
        return Proveedor::create($datos);
    }

    public function obtenerPorId($id)
    {
        return Proveedor::find($id);
    }

    public function actualizar($id, array $datos)
    {
        $proveedor = Proveedor::find($id);
        if ($proveedor) {
            $proveedor->update($datos);
        }
        return $proveedor;
    }

    public function eliminar($id)
    {
        $proveedor = Proveedor::find($id);
        if ($proveedor) {
            return $proveedor->delete();
        }
        return false;
    }
}