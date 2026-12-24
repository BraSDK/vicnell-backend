<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProveedorService;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    protected $proveedorService;
  
    public function __construct(ProveedorService $proveedorService)
    {
        $this->proveedorService = $proveedorService;
    }

    public function index(Request $request)
    {
        $tipo = $request->query('tipo'); // ?tipo=material | impresion | ambos
        return response()->json($this->proveedorService->obtenerTodos($tipo), 200);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|size:11|unique:proveedores,ruc',
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'dias_promedio_entrega' => 'nullable|integer|min:0',
            'tipo_proveedor' => 'required|in:material,impresion,ambos',
        ]);

        $proveedor = $this->proveedorService->crear($datosValidados);

        return response()->json(['mensaje' => 'Proveedor creado', 'data' => $proveedor], 201);
    }

    public function show(string $id)
    {
        $proveedor = $this->proveedorService->obtenerPorId($id);
        return response()->json(['data' => $proveedor], 200);
    }

    public function update(Request $request, string $id)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|size:11|unique:proveedores,ruc,' . $id,
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'dias_promedio_entrega' => 'nullable|integer|min:0',
            'tipo_proveedor' => 'required|in:material,impresion,ambos',
        ]);

        $proveedor = $this->proveedorService->actualizar($id, $datosValidados);

        return response()->json(['mensaje' => 'Proveedor actualizado', 'data' => $proveedor], 200);
    }

    public function destroy(string $id)
    {
        $this->proveedorService->eliminar($id);
        return response()->json(['mensaje' => 'Proveedor eliminado con éxito'], 200);
    }
}
