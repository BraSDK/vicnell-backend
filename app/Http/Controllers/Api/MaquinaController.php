<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MaquinaService;
use Illuminate\Http\Request;

class MaquinaController extends Controller
{
    protected $maquinaService;

    public function __construct(MaquinaService $maquinaService)
    {
        $this->maquinaService = $maquinaService;
    }

    public function index()
    {
        return response()->json($this->maquinaService->obtenerTodas(), 200);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'nombre' => 'required|string|max:255',
            'formato_max_ancho' => 'required|numeric|min:0',
            'formato_max_alto' => 'required|numeric|min:0',
            'costo_por_millar' => 'required|numeric|min:0',
            'requiere_placas' => 'boolean',
            'placas' => 'required_if:requiere_placas,true|array',
            'placas.*.tipo' => 'required|string|max:100',
            'placas.*.costo' => 'required|numeric|min:0',
        ]);

        // Si no requiere placas, garantizamos que el costo sea 0
        if (empty($datosValidados['requiere_placas'])) {
            $datosValidados['placas'] = [];
        }

        $maquina = $this->maquinaService->crear($datosValidados);
        return response()->json($maquina, 201);
    }

    public function show($id)
    {
        return response()->json($this->maquinaService->obtenerPorId($id), 200);
    }

    public function update(Request $request, $id)
    {
        $datosValidados = $request->validate([
            'proveedor_id' => 'sometimes|required|exists:proveedores,id',
            'nombre' => 'sometimes|required|string|max:255',
            'formato_max_ancho' => 'sometimes|required|numeric|min:0',
            'formato_max_alto' => 'sometimes|required|numeric|min:0',
            'costo_por_millar' => 'sometimes|required|numeric|min:0',
            'requiere_placas' => 'boolean',
            'placas' => 'required_if:requiere_placas,true|array',
            'placas.*.tipo' => 'required|string|max:100',
            'placas.*.costo' => 'required|numeric|min:0',
        ]);

        // Limpieza de datos: si cambian a "no requiere placas", reseteamos el costo
        if (isset($datosValidados['requiere_placas']) && !$datosValidados['requiere_placas']) {
            $datosValidados['placas'] = [];
        }

        $maquina = $this->maquinaService->actualizar($id, $datosValidados);
        return response()->json($maquina, 200);
    }

    public function destroy($id)
    {
        $this->maquinaService->eliminar($id);
        return response()->json(['message' => 'Máquina eliminada correctamente'], 200);
    }
}