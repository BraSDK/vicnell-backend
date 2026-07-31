<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TipoMaterialService;
use Illuminate\Http\Request;

class TipoMaterialController extends Controller
{
    protected $service;

    public function __construct(TipoMaterialService $service) {
        $this->service = $service;
    }

    public function index() {
        return response()->json(['data' => $this->service->obtenerTodos()], 200);
    }

    public function store(Request $request) {
        $datos = $request->validate(['nombre' => 'required|string|max:255|unique:tipos_materiales,nombre']);
        return response()->json(['mensaje' => 'Tipo creado', 'data' => $this->service->crear($datos)], 201);
    }

    public function update(Request $request, $id) {
        $datos = $request->validate(['nombre' => 'required|string|max:255|unique:tipos_materiales,nombre,' . $id]);
        return response()->json(['mensaje' => 'Tipo actualizado', 'data' => $this->service->actualizar($id, $datos)], 200);
    }

    public function destroy($id) {
        $this->service->eliminar($id);
        return response()->json(['mensaje' => 'Tipo eliminado'], 200);
    }
}