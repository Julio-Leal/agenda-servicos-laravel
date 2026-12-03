<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profissional;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Servico;
use APP\Models\User;

class ProfissionalController extends Controller {

    public function index() {
        $profissionais = Profissional::with('user')
            ->orderBy('id')
            ->get();

        return view('profissionais.index', compact('profissionais'));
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
            ->route('profissionais.index')
            ->with('success', 'Profissional cadastrado com sucesso!');
    }

    public function create() {
        return view('profissionais.create');
    }

    public function edit(Profissional $profissional) {
        $servicos = Servico::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $profissional->load('servicos');

        return view('profissionais.edit', compact(
            'profissional',
            'servicos'
        ));
    }

    public function update(Request $request, Profissional $profissional) {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($profissional->user_id),
            ],

            'telefone' => 'nullable|string|max:20',
            'especialidade' => 'nullable|string|max:100',
            'ativo' => 'required|boolean',

            'servicos' => 'nullable|array',
            'servicos.*' => [
                'integer',
                Rule::exists('servicos', 'id')->where('ativo', true),
            ],
        ]);

        DB::transaction(function () use ($dados, $profissional) {

            $profissional->user->update([
                'name' => $dados['nome'],
                'email' => $dados['email'],
            ]);

            $profissional->update([
                'telefone' => $dados['telefone'],
                'especialidade' => $dados['especialidade'],
                'ativo' => $dados['ativo'],
            ]);

            $profissional->servicos()->sync($dados['servicos'] ?? []);

        });

        return redirect()
            ->route('profissionais.index')
            ->with('success', 'Profissional atualizado com sucesso!');
    }
}
