@extends('layouts.app')

@section('title', 'Editar Serviço | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Editar serviço</h1>
        <p>
            Altere os dados do serviço cadastrado.
        </p>
    </div>
</header>
<section class="content-card">
    <form
        method="POST"
        action="{{ route('servicos.update', $servico) }}"
    >
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="{{ old('nome', $servico->nome) }}"
                    maxlength="100"
                    required
                >
                @error('nome')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="duracao">Duração (minutos)</label>
                <input
                    type="number"
                    id="duracao"
                    name="duracao"
                    min="1"
                    value="{{ old('duracao', $servico->duracao) }}"
                    required
                >
                @error('duracao')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="preco">Preço</label>
                <input
                    type="number"
                    id="preco"
                    name="preco"
                    min="0"
                    step="0.01"
                    value="{{ old('preco', $servico->preco) }}"
                    required
                >
                @error('preco')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="descricao">Descrição</label>

                <input
                    type="text"
                    id="descricao"
                    name="descricao"
                    value="{{ old('descricao', $servico->descricao) }}"
                >
                @error('descricao')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="ativo">Status</label>
                <select id="ativo" name="ativo" class="combo-box">
                    <option
                        value="1"
                        {{ old('ativo', $servico->ativo ? '1' : '0') == '1' ? 'selected' : '' }}
                    >
                        Ativo
                    </option>
                    <option
                        value="0"
                        {{ old('ativo', $servico->ativo ? '1' : '0') == '0' ? 'selected' : '' }}
                    >
                        Inativo
                    </option>
                </select>
                @error('ativo')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="form-actions">
            <a
                href="{{ route('servicos.index') }}"
                class="secondary-button delete"
            >
                Cancelar
            </a>
            <button
                type="submit"
                class="primary-button"
            >
                Salvar alterações
            </button>
        </div>
    </form>
</section>
@endsection
