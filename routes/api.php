<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\BlockGroupController;
use App\Http\Controllers\estacionController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\WebhookController;

Route::group([
    'prefix' => 'auth'

], function () {

    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);

});


Route::group([
    'prefix' => 'estacion',
    'middleware' => 'jwt'
], function () {
    
    Route::post('listar', [estacionController::class, 'listar']);
    Route::post('ver/{id}', [estacionController::class, 'ver']);
    Route::post('detalle/{block_id}', [estacionController::class, 'detalle']);
    Route::post('historico/{block_id}', [estacionController::class, 'historico']);
    Route::post('comparaciones_parametro', [estacionController::class, 'comparaciones_parametro']);
    Route::post('test', [estacionController::class, 'test']);
    Route::get('resumen/{block_id}', [BlockController::class, 'detalle_estacion']);

});

Route::group([
    'prefix' => 'grupo/estacion',
    'middleware' => 'jwt'
], function () {
    
    Route::post('crear', [BlockGroupController::class, 'usuario_crear']);
    Route::put('actualizar', [BlockGroupController::class, 'usuario_actualizar']);
    Route::patch('dar-baja/{block_group_id}', [BlockGroupController::class, 'usuario_dar_baja']);
    Route::patch('dar-alta/{block_group_id}', [BlockGroupController::class, 'usuario_dar_alta']);
    Route::get('ver/{block_group_id}', [BlockGroupController::class, 'usuario_ver']);
    Route::post('listar', [BlockGroupController::class, 'usuario_listar']);
    Route::get('listar-estaciones', [BlockGroupController::class, 'usuario_listar_estaciones']);
    
});



Route::group([
    'prefix' => 'sensor',
    'middleware' => 'jwt'
], function () {

	Route::post('ver/{slot_id}', [SlotController::class, 'ver']);
	Route::post('historico/{slot_id}', [SlotController::class, 'historico']);
});

Route::post('test', [WebhookController::class, 'test']);