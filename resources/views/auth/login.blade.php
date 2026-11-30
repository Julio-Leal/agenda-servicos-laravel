@extends('layouts.auth')

@section('title', 'Login | AgendaPro')

@section('content')
<section class="hero" aria-label="Apresentação">
    <div class="hero__content">
        <div class="hero__logo">
            <img src="assets/img/" alt="Logo">
            <h1>Agenda de Serviços</h1>
        </div>
        <div class="hero__description">
            <h2>Simplifique seus agendamentos</h2>
            <p>
                A plataforma mais completa para gerenciar seus serviços, 
                colaboradores e clientes em um só lugar.
            </p>
        </div>
        <div class="hero__tags" aria-label="Características da plataforma">
            <span class="tag">Rápido</span>
            <span class="tag">Profissional</span>
            <span class="tag">Seguro</span>
            <span class="tag">Automático</span>
        </div>
    </div>
</section>
<section class="login" aria-label="Área de login">
    <div class="login__content">
        <header class="login__header">
            <h2>Login</h2>
            <p>Entre na sua conta para continuar.</p>
        </header>
        @if ($errors->any())
            <div class="login__error" role="alert">
                @foreach ($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif
        <form 
            class="login__form"
            action="{{ route('login.autenticar') }}"
            method="POST"
        >
            @csrf 
            {{-- gera token de proteção contra requisições forjadas --}}
            <div class="form-group">
                <label for="email">E-mail</label>
                <input 
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Digite seu e-mail"
                    autocomplete="email"
                    required
                >
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input 
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    autocomplete="current-password"
                    required
                >
            </div>
            <div class="login__options">
                <a href="#">Esqueci minha senha</a>
            </div>
            <button type="submit" class="login__button">
                Entrar
            </button>
        </form>
    </div>
</section>
@endsection