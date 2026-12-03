<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profissional;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfissionalController extends Controller {
    
    public function index() {
        $profissionais = Profissional::with('user')
            ->orderBy('id')
            ->get();

        return view('profissionais.index', compact('profissionais'));
    }

    public function edit(Profissional $profissional) {
        return view('profissionais.edit', compact('profissional'));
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

        });

        return redirect()
            ->route('profissionais.index')
            ->with('success', 'Profissional atualizado com sucesso!');
    }
}
