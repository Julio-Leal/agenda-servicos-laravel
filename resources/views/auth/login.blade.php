<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="login-page">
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
                @if(!empty($erros))
                    <div class="login__error" role="alert">
                        @foreach ($erros as $erro):
                        <p>{{ $erro }}</p> 
                        @endforeach
                    </div>
                @endif
                <form 
                    class="login__form"
                    action=""
                    {{-- VERIFICAR COMO IMPLEMENTAR 📍📍📍 --}}
                >
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input 
                            type="email"
                            id="email"
                            name="email"
                            value="{{-- Verificar como implementar 📍📍📍 --}}"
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
    </main>
</body>
</html>