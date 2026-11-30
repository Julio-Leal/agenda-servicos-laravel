<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index']);

//rota temporária para testes
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');