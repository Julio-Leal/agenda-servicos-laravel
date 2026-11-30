<?php

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index']);

//rota temporária para testes
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');
 
//rota teste para a tela de login e cadastro
Route::get('/login', [LoginController::class, 'index']);
Route::get('/cadastro', [CadastroController::class, 'index']);