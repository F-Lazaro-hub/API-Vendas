<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\VendasController;
use App\Http\Controllers\VendedorController;

//Login \ Gerar token
Route::post('/token', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    //Clientes
    Route::get('/clientes', [ClienteController::class, 'listar']);
    Route::get('/clientes/buscar', [ClienteController::class, 'buscar']);
    Route::post('/clientes/criar', [ClienteController::class, 'criar']);
    Route::put('/clientes/atualizar', [ClienteController::class, 'atualizar']);
    Route::delete('/clientes/excluir', [ClienteController::class, 'excluir']);

    //Usuarios
    Route::get('/usuarios', [UserController::class, 'listar']);
    Route::get('/usuarios/buscar', [UserController::class, 'buscar']);
    Route::post('/usuarios/criar', [UserController::class, 'criar']);
    Route::put('/usuarios/atualizar', [UserController::class, 'atualizar']);
    Route::delete('/usuarios/excluir', [UserController::class, 'excluir']);

    //Produtos
    Route::get('/produtos', [ProdutoController::class, 'listar']);
    Route::get('/produtos/buscar', [ProdutoController::class, 'buscar']);
    Route::post('/produtos/criar', [ProdutoController::class, 'criar']);
    Route::put('/produtos/atualizar', [ProdutoController::class, 'atualizar']);
    Route::delete('/produtos/excluir', [ProdutoController::class, 'excluir']);

    //Vendedor
    Route::get('/vendedores', [VendedorController::class, 'listar']);
    Route::get('/vendedores/buscar', [VendedorController::class, 'buscar']);
    Route::post('/vendedores/criar', [VendedorController::class, 'criar']);
    Route::put('/vendedores/atualizar', [VendedorController::class, 'atualizar']);
    Route::delete('/vendedores/excluir', [VendedorController::class, 'excluir']);

    //Vendas
    Route::get('/vendas', [VendasController::class, 'listar']);
    Route::get('/vendas/buscar', [VendasController::class, 'buscar']);
    Route::post('/vendas/criar', [VendasController::class, 'criar']);
    // Route::put('/vendas/atualizar', [VendasController::class, 'atualizar']);
    Route::delete('/vendas/excluir', [VendasController::class, 'excluir']);
});

