@extends('layouts.app')
@section('titre', 'Blog — Université de Parakou')

@section('contenu')

{{-- ══ HERO — image pure sans overlay ══ --}}
<div class="hero" style="background-image: url('{{ asset('images/hero_2.jpg') }}');">
    {{-- Juste une barre de recherche flottante en bas, sans overlay coloré --}}
    <div class="hero-search-float">
        <div class="container">
            <form action="{{ route('articles.index') }}" method="GET" class="hero-search">
                <input type="text" name="q" placeholder="🔍 Rechercher un article, un auteur…"
                       value="{{ request('q') }}">
                <button type="submit">Rechercher</button>
            </form>
        </div>
    </div>
</div>

<div class="container page-layout">

    <div class="main-col">

        @if(request('q'))
            <div class="filtre-actif">
                <span>🔍 Résultats pour : <strong>"{{ request('q') }}"</strong> — {{ $articles->total() }} article(s)</span>
                <a href="{{ route('articles.index') }}" class="filtre-clear">✕ Effacer</a>
            </div>
        @elseif($categorieActive)
            <div class="filtre-actif">
                <span>📂 <strong>{{ $categorieActive->nom }}</strong> — {{ $articles->total() }} article(s)</span>
                <a href="{{ route('articles.index') }}" class="filtre-clear">✕ Effacer</a>
            </div>
        @endif

        @forelse($articles as $article)
            <article class="article-card">
                <a href="{{ route('articles.show', $article) }}" class="card-img-link">
                    <img src="{{ $article->image ? asset('storage/'.$article->image) : asset('images/news-default.png') }}"
                         alt="{{ $article->titre }}" class="card-img">
                </a>
                <div class="card-body">
                    <a href="{{ route('articles.index', ['categorie_id' => $article->categorie->id]) }}"
                       class="card-cat cat-color-{{ ($article->categorie->id % 5) + 1 }}">
                        {{ $article->categorie->nom }}
                    </a>
                    <h2 class="card-titre">
                        <a href="{{ route('articles.show', $article) }}">{{ $article->titre }}</a>
                    </h2>
                    <p class="card-extrait">{{ $article->extrait }}</p>
                    <div class="card-meta">
                        <div class="card-auteur">
                            <div class="auteur-initiale">{{ strtoupper(substr($article->auteur->name, 0, 1)) }}</div>
                            <span>{{ $article->auteur->name }}</span>
                        </div>
                        <span class="card-date">{{ $article->created_at->format('d/m/Y') }}</span>
                    </div>
                    <a href="{{ route('articles.show', $article) }}" class="card-lire">Lire l'article →</a>
                </div>
            </article>
        @empty
            <div class="vide">
                <p style="font-size:3rem;">📭</p>
                <p>Aucun article trouvé.</p>
            </div>
        @endforelse

        <div class="pagination-wrap">{{ $articles->links() }}</div>
    </div>

    <aside class="sidebar">
        <div class="widget">
            <h3 class="widget-title">📂 Catégories</h3>
            <ul class="cat-list">
                <li>
                    <a href="{{ route('articles.index') }}"
                       class="{{ !request('categorie_id') && !request('q') ? 'cat-active' : '' }}">
                        <span>Tous les articles</span>
                        <span class="cat-count">{{ $articles->total() }}</span>
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('articles.index', ['categorie_id' => $cat->id]) }}"
                           class="cat-sidebar-{{ ($cat->id % 5) + 1 }} {{ request('categorie_id') == $cat->id ? 'cat-active' : '' }}">
                            <span>{{ $cat->nom }}</span>
                            <span class="cat-count">{{ $cat->articles_publies_count ?? 0 }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @auth
            <div class="widget widget-action">
                <h3 class="widget-title">✦ Écrire</h3>
                <p>Partagez vos connaissances.</p>
                <a href="{{ route('articles.create') }}" class="btn-primary btn-block">Nouvel article</a>
            </div>
        @endauth
    </aside>
</div>
@endsection
