<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'Blog') — Université de Parakou</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<header class="navbar">
    <div class="navbar-inner">

        {{-- ✅ LOGO CORRIGÉ : bulle blanche autour du logo pour le rendre visible --}}
        <a href="{{ route('articles.index') }}" class="brand">
            <div class="brand-logo-wrap">
                <img src="{{ asset('images/logo.png') }}" alt="UP" class="brand-img">
            </div>
            <div class="brand-text">
                <span class="brand-nom">Université de Parakou</span>
                <span class="brand-sub">Blog Universitaire</span>
            </div>
        </a>

        <nav class="nav-links">
            <a href="{{ route('articles.index') }}"
               class="{{ request()->routeIs('articles.index') && !request('categorie_id') && !request('q') ? 'active' : '' }}">
                Accueil
            </a>
            @auth
                <a href="{{ route('articles.mes-articles') }}"
                   class="{{ request()->routeIs('articles.mes-articles') ? 'active' : '' }}">
                    Mes Articles
                </a>
            @endauth
        </nav>

        <form action="{{ route('articles.index') }}" method="GET" class="search-form">
            <input type="text" name="q" placeholder="🔍 Rechercher…"
                   value="{{ request('q') }}" class="search-input">
            <button type="submit" class="search-btn">Chercher</button>
        </form>

        <div class="nav-auth">
            @guest
                <a href="{{ route('login') }}" class="btn-nav-login">🔑 Connexion</a>
                <a href="{{ route('register') }}" class="btn-nav-register">✚ S'inscrire</a>
            @else
                <a href="{{ route('articles.create') }}" class="btn-secondary">+ Écrire</a>
                <div class="user-dropdown" tabindex="0">
                    <div class="user-initiale">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span class="user-name">{{ Str::limit(Auth::user()->name, 12) }}</span>
                    <div class="dropdown-menu">
                        <a href="{{ route('articles.mes-articles') }}">📝 Mes articles</a>
                        <a href="{{ route('profile.edit') }}">👤 Mon profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">🚪 Déconnexion</button>
                        </form>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</header>

@if(session('succes'))
    <div class="flash flash-ok">{{ session('succes') }}</div>
@endif
@if($errors->any())
    <div class="flash flash-err">
        @foreach($errors->all() as $err)<p>⚠ {{ $err }}</p>@endforeach
    </div>
@endif

<main>@yield('contenu')</main>

<footer class="footer">
    <div class="container footer-inner">
        <div class="footer-logo-wrap-sm">
            <img src="{{ asset('images/logo.png') }}" alt="UP" class="footer-logo">
        </div>
        <div>
            <strong>Université de Parakou</strong>
            <p>Blog Universitaire · Parakou, Bénin</p>
        </div>
        <p class="footer-copy">© {{ date('Y') }} Tous droits réservés</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
