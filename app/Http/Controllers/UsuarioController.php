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

    public function edit(User $usuario) {
        return view('usuarios.edit', compact('usuario'));
    }


    public function update(Request $request, User $usuario) {

        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'senha' => 'nullable|string|min:6|confirmed',
            'tipo' => 'required|in:administrador,profissional',
        ]);

        DB::transaction(function () use ($dados, $usuario) {
            if (!empty($dados['senha'])) {
                $dados['password'] = $dados['senha'];
            }

            unset($dados['senha']);

            $usuario->update($dados);

            if ($usuario->tipo === 'profissional') {
                $usuario->profissional()->firstOrCreate([]);
            } else {
                $usuario->profissional()->delete();
            }

        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $usuario) {
        if($usuario->id === auth()->id()) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'Não é possível realizar esta exclusão.');
        }

        $usuario->delete();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário excluído com sucesso');
    }
}
