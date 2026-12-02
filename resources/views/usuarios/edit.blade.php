@extends('layouts.app')

@section('title', 'Editar usuário | AgendaPro')

@section('content')

<header class="page-header">
    <div>
        <h1>Editar usuário</h1>
        <p>Atualize os dados do usuário.</p>
    </div>
</header>

<section class="content-card">

    <form
        id="form-usuario"
        method="POST"
        action="{{ route('usuarios.update', $usuario) }}"
    >
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label for="name">Nome</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="255"
                    value="{{ old('name', $usuario->name) }}"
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
                    value="{{ old('email', $usuario->email) }}"
                    required
                >

                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="senha">Nova senha (opcional)</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    autocomplete="new-password"
                    minlength="6"
                >

                @error('senha')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="senha_confirmation">Confirmar nova senha</label>
                <input
                    type="password"
                    id="senha_confirmation"
                    name="senha_confirmation"
                    autocomplete="new-password"
                >
            </div>
        
            <div class="form-group">
                <label for="tipo">Tipo de usuário</label>
                <select id="tipo" name="tipo" required class="combo-box">
                    <option
                        value="profissional"
                        @selected(old('tipo', $usuario->tipo) === 'profissional')
                    >
                        Profissional
                    </option>
                    <option
                        value="administrador"
                        @selected(old('tipo', $usuario->tipo) === 'administrador')
                    >
                        Administrador
                    </option>
                </select>

                @error('tipo')
                    <p>{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="form-actions">

            <a
                href="{{ route('usuarios.index') }}"
                class="secondary-button delete"
            >
                Cancelar
            </a>

            <button type="submit" class="primary-button">
                Salvar alterações
            </button>

        </div>

    </form>

</section>

@endsection
