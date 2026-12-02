@extends('layouts.app')

@section('title', 'Cadastrar usuário | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Novo usuário</h1>
        <p>
            Cadastre uma nova conta de acesso ao sistema.
        </p>
    </div>
</header>

<section class="content-card">

    <form
        id="form-usuario"
        method="POST"
        action="{{ route('usuarios.store') }}"
    >
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="name">Nome</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="255"
                    value="{{ old('name') }}"
                    required
                >

                @error('name')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >

                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    autocomplete="new-password"
                    minlength="6"
                    required
                >

                @error('senha')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="senha_confirmation">Confirmar senha</label>
                <input
                    type="password"
                    id="senha_confirmation"
                    name="senha_confirmation"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tipo">Tipo de usuário</label>
                <select id="tipo" name="tipo" required class="combo-box">
                    <option value="">Selecione</option>

                    <option
                        value="administrador"
                        @selected(old('tipo') === 'administrador')
                    >
                        Administrador
                    </option>

                    <option
                        value="profissional"
                        @selected(old('tipo') === 'profissional')
                    >
                        Profissional
                    </option>
                </select>

                @error('tipo')
                    <p>{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="primary-button">
                Cadastrar usuário
            </button>

            <a
                href="{{ route('usuarios.index') }}"
                class="secondary-button delete"
            >
                Cancelar
            </a>

        </div>

    </form>

</section>

@endsection
