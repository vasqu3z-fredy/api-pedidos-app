<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteController;

// Opcional (solo dev): reiniciar BD y reseed
Route::get('/seed-again', [ReporteController::class, 'seedAgain']);

// Consultas solicitadas
Route::get('/pedidos/usuario-2',            [ReporteController::class, 'pedidosUsuario2']);
Route::get('/pedidos/detallados',           [ReporteController::class, 'pedidosConUsuario']);
Route::get('/pedidos/rango-100-250',        [ReporteController::class, 'pedidosEntre100y250']);
Route::get('/usuarios/empiezan-r',          [ReporteController::class, 'usuariosEmpiezanConR']);
Route::get('/pedidos/total-usuario-5',      [ReporteController::class, 'totalPedidosUsuario5']);
Route::get('/pedidos/ordenados-total-desc', [ReporteController::class, 'pedidosOrdenadosPorTotalDesc']);
Route::get('/pedidos/suma-total',           [ReporteController::class, 'sumaTotalPedidos']);
Route::get('/pedidos/mas-barato',           [ReporteController::class, 'pedidoMasBarato']);
Route::get('/pedidos/agrupados-usuario',    [ReporteController::class, 'pedidosAgrupadosPorUsuario']);
