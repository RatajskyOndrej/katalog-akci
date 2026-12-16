<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog akcí') | Termín</title>
    {{-- Vlastní CSS přímo z public/css. Není potřeba Vite ani Node.js. --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="site-header">
    <div class="shell nav">
        <a class="brand" href="{{ route('events.index') }}">
            <span class="brand-symbol" aria-hidden="true">T<span>.</span></span>
            <span>Termín</span>
        </a>
        <nav aria-label="Hlavní navigace">
            <a @class(['nav-link', 'selected' => request()->routeIs('events.index', 'events.show')]) href="{{ route('events.index') }}">Katalog akcí</a>
            <a @class(['nav-link', 'selected' => request()->routeIs('admin.*', 'events.create', 'events.edit')]) href="{{ route('admin.events.index') }}">Správa akcí</a>
        </nav>
    </div>
</header>

<main class="shell main">
    {{-- Zprávy po provedení akce a chyby serverové validace. --}}
    @if (session('success'))
        <div class="notice success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice error" role="alert">
            <strong>Zkontrolujte zadané údaje:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="shell footer-inner">
        <span>Termín · Katalog akcí</span>
        <span>Školní projekt v Laravelu</span>
    </div>
</footer>
</body>
</html>
