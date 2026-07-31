<?php

namespace App\Services;

use App\Models\Cotizacion;
use App\Models\Inventario;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class ReporteService
{
    public function obtenerMétricasDashboard()
    {
        // 1. Calcular el total acumulado en base a los márgenes elegidos de cotizaciones aprobadas
        // Tomaremos el total_margen_1 como referencia del monto aprobado básico
        $totalAprobado = Cotizacion::where('estado', 'aprobado')->sum('total_margen_1');
        $cantidadPendientes = Cotizacion::where('estado', 'pendiente')->count();

        // 2. Alertas de Stock Mínimo (Insumos en zona crítica de reposición)
        $alertasStock = Inventario::with('itemCatalogo.proveedor')
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->get()
            ->map(function ($inv) {
                return [
                    'material' => $inv->itemCatalogo->nombre,
                    'proveedor' => $inv->itemCatalogo->proveedor->razon_social ?? 'Sin Proveedor',
                    'stock_actual' => $inv->stock_actual,
                    'stock_minimo' => $inv->stock_minimo,
                ];
            });

        // 3. Top Clientes (Los que más cotizaciones han generado en el sistema)
        $topClientes = Cliente::withCount('cotizaciones')
            ->orderBy('cotizaciones_count', 'desc')
            ->take(3)
            ->get()
            ->map(function ($cliente) {
                return [
                    'razon_social' => $cliente->razon_social,
                    'ruc' => $cliente->ruc,
                    'total_cotizaciones' => $cliente->cotizaciones_count
                ];
            });

        return [
            'resumen_financiero' => [
                'total_dinero_aprobado' => round($totalAprobado, 2),
                'cotizaciones_en_espera' => $cantidadPendientes,
            ],
            'alertas_almacen' => $alertasStock,
            'top_clientes' => $topClientes
        ];
    }
}