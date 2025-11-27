<?php

use App\Http\Controllers\FuncionarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('user', UserController::class);
Route::resource('produto', ProdutoController::class);
Route::resource('funcionario', FuncionarioController::class);