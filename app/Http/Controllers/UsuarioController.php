<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index() {
        $usuarios = User::query()
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function store(Request $request) {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'senha' => 'required|string|min:6|confirmed',
            'tipo' => 'required|in:administrador,profissional',
        ]);

        DB::transaction(function () use ($dados) {
            $usuario = User::create([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'tipo' => $dados['tipo'],
                'password' => $dados['senha'],
            ]);

            if($usuario->tipo === 'profissional') {
                $usuario->profissional()->create([]);
            }

        });

        return redirect() 
            ->route('usuarios.index')
            ->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function create() {
        return view('usuarios.create');
    }
}
