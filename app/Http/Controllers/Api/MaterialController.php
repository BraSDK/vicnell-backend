<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MaterialService;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    protected $service;

    public function __construct(MaterialService $service) {
        $this->service = $service;
    }

    public function index() {
        return response()->json(['data' => $this->service->obtenerTodos()], 200);
    }

    public function store(Request $request) {
        $datos = $request->validate([
            'tipo_material_id' => 'required|exists:tipos_materiales,id',
            'nombre' => 'required|string|max:255'
        ]);
        return response()->json(['mensaje' => 'Material creado', 'data' => $this->service->crear($datos)], 201);
    }

    public function update(Request $request, $id) {
        $datos = $request->validate([
            'tipo_material_id' => 'required|exists:tipos_materiales,id',
            'nombre' => 'required|string|max:255'
        ]);
        return response()->json(['mensaje' => 'Material actualizado', 'data' => $this->service->actualizar($id, $datos)], 200);
    }

    public function destroy($id) {
        $this->service->eliminar($id);
        return response()->json(['mensaje' => 'Material eliminado'], 200);
    }
}