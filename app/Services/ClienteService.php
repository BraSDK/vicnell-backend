<?php

namespace App\Services;

use App\Models\Cliente;

class ClienteService
{
    public function obtenerTodos()
    {
        return Cliente::all();
    }

    public function crear(array $datos)
    {
        return Cliente::create($datos);
    }

    public function obtenerPorId($id)
    {
        return Cliente::find($id);
    }

    public function actualizar($id, array $datos)
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->update($datos);
        }
        return $cliente;
    }

    public function eliminar($id)
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            return $cliente->delete();
        }
        return false;
    }
}