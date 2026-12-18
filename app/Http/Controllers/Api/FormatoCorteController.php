<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FormatoCorteService;
use Illuminate\Http\Request;

class FormatoCorteController extends Controller
{
    protected $formatoCorteService;

    public function __construct(FormatoCorteService $formatoCorteService)
    {
        $this->formatoCorteService = $formatoCorteService;
    }

    public function index(Request $request)
    {
        $tipo = $request->query('tipo'); // Permite filtrar opcionalmente por ?tipo=pliego o ?tipo=corte
        return response()->json($this->formatoCorteService->obtenerTodos($tipo), 200);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => 'required|string|max:150',
            'tipo' => 'required|in:pliego,corte',
            'ancho' => 'required|numeric|min:0.1',
            'alto' => 'required|numeric|min:0.1',
        ]);

        $formato = $this->formatoCorteService->crear($datosValidados);
        return response()->json($formato, 201);
    }

    public function update(Request $request, $id)
    {
        $datosValidados = $request->validate([
            'nombre' => 'sometimes|required|string|max:150',
            'tipo' => 'sometimes|required|in:pliego,corte',
            'ancho' => 'sometimes|required|numeric|min:0.1',
            'alto' => 'sometimes|required|numeric|min:0.1',
        ]);

        $formato = $this->formatoCorteService->actualizar($id, $datosValidados);
        return response()->json($formato, 200);
    }

    public function destroy($id)
    {
        $this->formatoCorteService->eliminar($id);
        return response()->json(['message' => 'Formato eliminado correctamente'], 200);
    }
}
