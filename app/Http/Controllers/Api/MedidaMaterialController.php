<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MedidaMaterialService;
use Illuminate\Http\Request;

class MedidaMaterialController extends Controller
{
    protected $service;

    public function __construct(MedidaMaterialService $service) {
        $this->service = $service;
    }

    public function index() {
        return response()->json(['data' => $this->service->obtenerTodos()], 200);
    }

    public function store(Request $request) {
        $datos = $request->validate([
            'material_id'   => 'required|exists:materiales,id',
            'proveedor_id'  => 'required|exists:proveedores,id',
            'ancho_cm'      => 'required|numeric|min:0',
            'alto_cm'       => 'required|numeric|min:0',
            'maquina_id'    => 'nullable|exists:maquinas,id',
            'unidad_medida' => 'required|string|max:50',
            'costo_base'    => 'required|numeric|min:0',
            'pdf_corte_base'=> 'nullable|file|mimes:pdf|max:2048' // Validación de archivo PDF max 2MB
        ]);
        // Lógica de subida de archivo
        if ($request->hasFile('pdf_corte_base')) {
            $path = $request->file('pdf_corte_base')->store('cortes_base', 'public');
            $datos['pdf_corte_base'] = $path;
        }

        return response()->json(['mensaje' => 'Medida creada', 'data' => $this->service->crear($datos)], 201);
    }

    public function update(Request $request, $id) {
        $datos = $request->validate([
            'material_id'   => 'required|exists:materiales,id',
            'proveedor_id'  => 'required|exists:proveedores,id',
            'ancho_cm'      => 'required|numeric|min:0',
            'alto_cm'       => 'required|numeric|min:0',
            'maquina_id'    => 'nullable|exists:maquinas,id',
            'unidad_medida' => 'required|string|max:50',
            'costo_base'    => 'required|numeric|min:0',
            'pdf_corte_base'=> 'nullable|file|mimes:pdf|max:2048'
        ]);

        // Manejo de actualización del PDF si envían uno nuevo
        if ($request->hasFile('pdf_corte_base')) {
            $path = $request->file('pdf_corte_base')->store('cortes_base', 'public');
            $datos['pdf_corte_base'] = $path;
            
            // Opcional: Podrías añadir lógica aquí para borrar el PDF antiguo del storage usando $this->service->obtenerPorId($id)
        }

        return response()->json(['mensaje' => 'Medida actualizada', 'data' => $this->service->actualizar($id, $datos)], 200);
    }

    public function destroy($id) {
        $this->service->eliminar($id);
        return response()->json(['mensaje' => 'Medida eliminada'], 200);
    }

    public function historial($id) {
        return response()->json(['data' => $this->service->obtenerHistorial($id)], 200);
    }
}