@extends('layouts.app')

@section('title', 'Editar profissional | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Editar profissional</h1>
        <p>
            Altere os dados do profissional cadastrado.
        </p>
    </div>
</header>
<section class="content-card">
    <div class="content-card__header">
        <div>
            <h2>Dados do profissional</h2>
            <p>
                Atualize as informações necessárias.
            </p>
        </div>
    </div>
    <form
        method="POST"
        action="{{ route('profissionais.update', $profissional->id) }}"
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
                    value="{{ old('nome', $profissional->user->name) }}"
                    required
                >
                @error('nome')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input
                    type="text"
                    id="telefone"
                    name="telefone"
                    value="{{ old('telefone', $profissional->telefone) }}"
                    placeholder="(00) 00000-0000"
                >
                @error('telefone')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $profissional->user->email) }}"
                    required
                >
                @error('email')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="especialidade">Especialidade</label>
                <input
                    type="text"
                    id="especialidade"
                    name="especialidade"
                    value="{{ old('especialidade', $profissional->especialidade) }}"
                >
                @error('especialidade')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="ativo">Status</label>
                <select id="ativo" name="ativo" class="combo-box">
                    <option value="1"
                        {{ old('ativo', $profissional->ativo ? '1' : '0') == '1' ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo', $profissional->ativo ? '1' : '0') == '0' ? 'selected' : '' }}>
                        Inativo
                    </option>
                </select>
                @error('ativo')
                    <span role="alert">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- add now --}}
        <div class="form-section">

            <div class="form-section__header">
                <h3>Serviços oferecidos</h3>
                <p>
                    Selecione os serviços que este profissional está habilitado a realizar.
                </p>
            </div>

            @if ($servicos->isEmpty())
                <p>Nenhum serviço ativo disponível para associação.</p>
            @else
                <div class="servicos-checkbox-grid">

                    @foreach ($servicos as $servico)
                        <label class="servico-checkbox">

                            <input
                                type="checkbox"
                                name="servicos[]"
                                value="{{ $servico->id }}"
                                {{ $profissional->servicos->contains('id', $servico->id) ? 'checked' : '' }}
                            >

                            <span class="servico-checkbox__content">
                                <span class="servico-checkbox__name">
                                    {{ $servico->nome }}
                                </span>

                                <span class="servico-checkbox__details">
                                    {{ $servico->duracao }} minutos
                                    ·
                                    R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                </span>
                            </span>

                        </label>
                    @endforeach

                </div>
            @endif

        </div>
        {{-- add now --}}

        <div class="form-actions">
            <a
                href="{{ route('profissionais.index') }}"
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
