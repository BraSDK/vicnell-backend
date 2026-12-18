<?php

namespace App\Services;

use App\Models\Maquina;
use Illuminate\Support\Facades\DB;

class MaquinaService
{
    public function obtenerTodas()
    {
        // Traemos la máquina junto con su proveedor asociado
        return Maquina::with(['proveedor', 'placas'])->orderBy('nombre', 'asc')->get();
    }

    public function obtenerPorId($id)
    {
        return Maquina::with(['proveedor', 'placas'])->findOrFail($id);
    }

    public function crear(array $datos)
    {
        return DB::transaction(function () use ($datos) {
            $placas = $datos['placas'] ?? [];
            unset($datos['placas']);

            $maquina = Maquina::create($datos);

            if (!empty($datos['requiere_placas']) && !empty($placas)) {
                $maquina->placas()->createMany($placas);
            }

            return $maquina->load(['proveedor', 'placas']);
        });
    }

    public function actualizar($id, array $datos)
    {
        return DB::transaction(function () use ($id, $datos) {
            $maquina = Maquina::findOrFail($id);
            $placas = $datos['placas'] ?? null;
            unset($datos['placas']);

            $maquina->update($datos);

            // Si desmarcaron requiere_placas, limpiamos cualquier placa registrada
            if (array_key_exists('requiere_placas', $datos) && !$datos['requiere_placas']) {
                $maquina->placas()->delete();
            } elseif ($placas !== null) {
                $maquina->placas()->delete();
                if (!empty($placas)) {
                    $maquina->placas()->createMany($placas);
                }
            }

            return $maquina->load(['proveedor', 'placas']);
        });
    }

    public function eliminar($id)
    {
        $maquina = Maquina::findOrFail($id);
        $maquina->delete();
        
        return true;
    }
}