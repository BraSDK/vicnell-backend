<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProveedorController;
use App\Http\Controllers\Api\CotizacionController;
use App\Http\Controllers\Api\InventarioController;
use App\Http\Controllers\Api\OrdenTrabajoController;
use App\Http\Controllers\Api\ItemCatalogoController;
use App\Http\Controllers\Api\TipoMaterialController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Controllers\Api\MaquinaController;
use App\Http\Controllers\Api\FormatoCorteController;
use App\Http\Controllers\Api\MedidaMaterialController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (No requieren Token)
|--------------------------------------------------------------------------
*/
Route::post('login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Token Bearer de Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    // Gestión de Sesión
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    // Endpoints del Sprint 1 (Catálogos Base)
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('proveedores', ProveedorController::class);
    Route::get('items-catalogo/{item}/historial', [ItemCatalogoController::class, 'historial']);
    Route::apiResource('items-catalogo', ItemCatalogoController::class);

    // Endpoints de cotizaciones
    Route::apiResource('cotizaciones', CotizacionController::class)->only(['index', 'store', 'show']);
    Route::get('cotizaciones/{id}/pdf', [CotizacionController::class, 'descargarPdf']);
    Route::patch('cotizaciones/{id}/estado', [CotizacionController::class, 'cambiarEstado']);
    Route::apiResource('cotizaciones', CotizacionController::class)->only(['index', 'store', 'show']);
    Route::patch('cotizaciones/{id}/margen', [CotizacionController::class, 'cambiarMargen']);
    Route::post('cotizaciones/subir-corte', [CotizacionController::class, 'subirPdfCortePersonalizado']);

    // Endpoints del Sprint 2 (Materiales)
    Route::get('medidas-materiales/{id}/historial', [MedidaMaterialController::class, 'historial']);

    // Rutas de Materiales
    Route::apiResource('tipos-materiales', TipoMaterialController::class)->except(['show']);
    Route::apiResource('materiales', MaterialController::class)->except(['show']);
    Route::apiResource('medidas-materiales', MedidaMaterialController::class)->except(['show']);

    // Rutas de Maquinas
    Route::apiResource('maquinas', MaquinaController::class);

    //
    Route::apiResource('formatos-corte', FormatoCorteController::class)->except(['show']);

    //Endpoints de Servicios
    Route::get('servicios/{id}/historial', [ServicioController::class, 'historial']);
    Route::apiResource('servicios', ServicioController::class)->except(['show']);

    // Endpoints del Sprint 3 (Órdenes de Trabajo)
    Route::get('orden-trabajos', [OrdenTrabajoController::class, 'index']);
    Route::post('orden-trabajos/generar', [OrdenTrabajoController::class, 'generarDesdeCotizacion']);
    Route::patch('/orden-trabajo-detalles/{id}/entrega', [OrdenTrabajoController::class, 'actualizarEntregaDetalle']);
    Route::patch('/orden-trabajo/{id}/estado', [App\Http\Controllers\Api\OrdenTrabajoController::class, 'actualizarEstado']);

    // Endpoints del Sprint 4 (Inventario y Almacén)
    Route::get('inventario', [InventarioController::class, 'index']);
    Route::get('inventario/kardex', [InventarioController::class, 'kardex']);
    Route::post('inventario/movimiento-manual', [InventarioController::class, 'movimientoManual']);
    Route::post('inventario/procesar-ot', [InventarioController::class, 'procesarOrden']);

    // Endpoints del Sprint 5 (Dashboard e Indicadores)
    Route::get('dashboard/stats', [ReporteController::class, 'obtenerEstadisticas']);

});