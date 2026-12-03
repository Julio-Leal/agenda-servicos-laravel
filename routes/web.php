<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ProfissionalController;

use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index']);
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'autenticar'])->name('login.autenticar');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'sair'])
    ->name('logout');

    Route::middleware('tipo:administrador')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');
        
        Route::post('/usuarios', [UsuarioController::class, 'store'])
            ->name('usuarios.store');

        Route::get('/usuarios/create', [UsuarioController::class, 'create'])
            ->name('usuarios.create');

        Route::get('/usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])
            ->name('usuarios.edit');

        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
            ->name('usuarios.update');
        
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
            ->name('usuarios.destroy');
        
        Route::get('/servicos', [ServicoController::class, 'index'])
            ->name('servicos.index');

        Route::get('/servicos/create', [ServicoController::class, 'create'])
            ->name('servicos.create');

        Route::post('/servicos', [ServicoController::class, 'store'])
            ->name('servicos.store');

        Route::get('/servicos/{servico}/edit', [ServicoController::class, 'edit'])
            ->name('servicos.edit');
    
        Route::put('/servicos/{servico}', [ServicoController::class, 'update'])
            ->name('servicos.update');

        Route::get('/profissionais', [ProfissionalController::class, 'index'])
            ->name('profissionais.index');

        Route::post('/profissionais', [ProfissionalController::class, 'store'])
            ->name('profissionais.store');

        Route::get('/profissionais/create', [ProfissionalController::class, 'create'])
            ->name('profissionais.create');

        Route::get('/profissionais/{profissional}/edit', [ProfissionalController::class, 'edit'])
            ->name('profissionais.edit');

        Route::put('/profissionais/{profissional}', [ProfissionalController::class, 'update'])
            ->name('profissionais.update');
    });
});
