<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servico;

class ServicoController extends Controller
{
    public function index() {
        $servicos = Servico::query()
            ->orderBy('nome')
            ->get();

        return view('servicos.index', compact('servicos'));
    }

    public function create() {
        return view('servicos.create');
    }

    public function store(Request $request) {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'duracao' => 'required|integer|min:1',
            'preco' => 'required|numeric|min:0',
        ]);

        Servico::create($dados);

        return redirect()
            ->route('servicos.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    public function edit(Servico $servico) {
        return view('servicos.edit', compact('servico'));
    }

    public function update(Request $request, Servico $servico) {

        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'duracao' => 'required|integer|min:1',
            'preco' => 'required|numeric|min:0',
            'ativo' => 'required|boolean',
        ]);

        $servico->update($dados);

        return redirect()
            ->route('servicos.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }
}
