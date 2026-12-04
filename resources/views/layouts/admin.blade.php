<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <title>Painel de Registos</title>
</head>
<body>
    <header class="p-3 text-bg-primary">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="{{ route('users.index') }}" class="text-white text-decoration-none fw-bold">Painel de Registos</a>
            <nav class="d-flex align-items-center gap-3" aria-label="Navegação principal">
                <a href="{{ route('users.index') }}" class="text-white">Usuários</a>
                <a href="{{ route('users.create') }}" class="text-white">Cadastrar</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Terminar sessão</button>
                </form>
            </nav>
        </div>
    </header>
    <main class="container py-3">
        @yield('conteudo da página')
    </main>
</body>
</html>
