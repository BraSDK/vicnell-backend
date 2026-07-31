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
    Route::apiResource('cotizaciones', CotizacionController::class)->only(['index', 'store', 'show']);

    // Endpoints del Sprint 2 (Materiales)
    Route::get('medidas-materiales/{id}/historial', [MedidaMaterialController::class, 'historial']);

    // Rutas CRUD
    Route::apiResource('tipos-materiales', TipoMaterialController::class)->except(['show']);
    Route::apiResource('materiales', MaterialController::class)->except(['show']);
    Route::apiResource('medidas-materiales', MedidaMaterialController::class)->except(['show']);

    // Endpoints del Sprint 3 (Órdenes de Trabajo)
    Route::get('orden-trabajos', [OrdenTrabajoController::class, 'index']);
    Route::post('orden-trabajos/generar', [OrdenTrabajoController::class, 'generarDesdeCotizacion']);

    // Endpoints del Sprint 4 (Inventario y Almacén)
    Route::get('inventario', [InventarioController::class, 'index']);
    Route::get('inventario/kardex', [InventarioController::class, 'kardex']);
    Route::post('inventario/movimiento-manual', [InventarioController::class, 'movimientoManual']);
    Route::post('inventario/procesar-ot', [InventarioController::class, 'procesarOrden']);

    // Endpoints del Sprint 5 (Dashboard e Indicadores)
    Route::get('dashboard/stats', [ReporteController::class, 'obtenerEstadisticas']);

});