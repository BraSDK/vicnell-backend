<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProveedorService;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    protected $proveedorService;
    /**
     * Display a listing of the resource.
     */
    public function __construct(ProveedorService $proveedorService)
    {
        $this->proveedorService = $proveedorService;
    }

    public function index()
    {
        return response()->json($this->proveedorService->obtenerTodos(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|size:11|unique:proveedores,ruc',
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'dias_promedio_entrega' => 'nullable|integer|min:0',
        ]);

       $proveedor = $this->proveedorService->crear($datosValidados);
        
        return response()->json(['mensaje' => 'Proveedor creado', 'data' => $proveedor], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $proveedor = $this->proveedorService->obtenerPorId($id);
        return response()->json(['data' => $proveedor], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|size:11|unique:proveedores,ruc,' . $id, // Permite mantener el mismo RUC al editar
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'dias_promedio_entrega' => 'nullable|integer|min:0',
        ]);

        $proveedor = $this->proveedorService->actualizar($id, $datosValidados);
        
        return response()->json(['mensaje' => 'Proveedor actualizado', 'data' => $proveedor], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->proveedorService->eliminar($id);
        return response()->json(['mensaje' => 'Proveedor eliminado con éxito'], 200);
    }
}
