<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AgendaPro')Document</title>
    @vite(['resources/css/app.css'])
    @stack('styles')
</head>
<body>
    <main class="login-page">
        @yield('content')
    </main>
</body>
</html>