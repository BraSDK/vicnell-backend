<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ClienteService;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $clienteService;

    // Inyectamos el servicio en el constructor
    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public function index()
    {
        return response()->json($this->clienteService->obtenerTodos(), 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'required|string|max:255',
            'ruc' => 'required|string|size:11|unique:clientes,ruc',
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'margen_1' => 'nullable|numeric|min:0|max:99.99',
            'margen_2' => 'nullable|numeric|min:0|max:99.99',
            'margen_3' => 'nullable|numeric|min:0|max:99.99',
        ]);

        $cliente = $this->clienteService->crear($datosValidados);
        return response()->json(['mensaje' => 'Cliente creado', 'data' => $cliente], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cliente = $this->clienteService->obtenerPorId($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        return response()->json($cliente, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datosValidados = $request->validate([
            'razon_social' => 'sometimes|required|string|max:255',
            'ruc' => 'sometimes|required|string|size:11|unique:clientes,ruc,' . $id,
            'nombre_contacto' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'margen_1' => 'nullable|numeric|min:0|max:99.99',
            'margen_2' => 'nullable|numeric|min:0|max:99.99',
            'margen_3' => 'nullable|numeric|min:0|max:99.99',
        ]);

        $cliente = $this->clienteService->actualizar($id, $datosValidados);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        return response()->json(['mensaje' => 'Cliente actualizado', 'data' => $cliente], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminado = $this->clienteService->eliminar($id);
        if (!$eliminado) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        return response()->json(['mensaje' => 'Cliente eliminado con éxito'], 200);
    }
}
