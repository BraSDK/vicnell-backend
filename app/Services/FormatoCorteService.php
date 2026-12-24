<?php

namespace App\Services;

use App\Models\FormatoCorte;
use Illuminate\Support\Facades\DB;

class FormatoCorteService
{
    public function obtenerTodos(?string $tipo = null)
    {
        return FormatoCorte::with(['proveedor', 'material', 'servicio', 'precios'])
            ->when($tipo, fn($query) => $query->where('tipo', $tipo))
            ->orderBy('nombre', 'asc')
            ->get();
    }

    public function obtenerPorId($id)
    {
        return FormatoCorte::with(['proveedor', 'material', 'servicio', 'precios'])
            ->findOrFail($id);
    }

    public function crear(array $datos)
    {
        return DB::transaction(function () use ($datos) {
            $precios = $datos['precios'] ?? [];
            unset($datos['precios']);

            $formato = FormatoCorte::create($datos);

            if (!empty($precios)) {
                $formato->precios()->createMany($precios);
            }

            return $formato->load(['proveedor', 'material', 'servicio', 'precios']);
        });
    }

    public function actualizar($id, array $datos)
    {
        return DB::transaction(function () use ($id, $datos) {
            $formato = FormatoCorte::findOrFail($id);

            $tienePrecios = array_key_exists('precios', $datos);
            $precios = $datos['precios'] ?? [];
            unset($datos['precios']);

            $formato->update($datos);

            if ($tienePrecios) {
                $formato->precios()->delete();
                if (!empty($precios)) {
                    $formato->precios()->createMany($precios);
                }
            }

            return $formato->load(['proveedor', 'material', 'servicio', 'precios']);
        });
    }

    public function eliminar($id)
    {
        $formato = FormatoCorte::findOrFail($id);
        $formato->delete();

        return true;
    }
}