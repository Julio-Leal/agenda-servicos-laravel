@extends('layouts.app')

@section('title', 'Novo Serviço | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Novo serviço</h1>
        <p>
            Cadastre um novo serviço no sistema.
        </p>
    </div>
</header>
<section class="content-card">
    <form
        method="POST"
        action="{{ route('servicos.store') }}"
    >
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="{{ old('nome') }}"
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
                    value="{{ old('duracao') }}"
                    min="1"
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
                    value="{{ old('preco') }}"
                    min="0"
                    step="0.01"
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
                    value="{{ old('descricao') }}"
                >
                @error('descricao')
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
                Cadastrar serviço
            </button>
        </div>
    </form>
</section>
@endsection
