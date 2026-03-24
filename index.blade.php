@extends('layouts.app')
@section('titre', 'Blog — Université de Parakou')

@section('contenu')

{{-- ═══ HERO ═══ --}}
<div class="hero">
    <div class="container">
        <h2>Blog de l'Université de Parakou</h2>
        <p>Actualités, recherches et vie universitaire à Parakou</p>
    </div>
</div>

<div class="container page-layout">

    {{-- ═══ COLONNE PRINCIPALE ═══ --}}
    <div class="main-col">

        {{-- T06 — Titre du filtre actif --}}
        @if($categorieActive)
            <div class="filtre-actif">
                <span>Catégorie : <strong>{{ $categorieActive->nom }}</strong></span>
                <a href="{{ route('articles.index') }}" class="filtre-clear">✕ Spprimer le filtre</a>
            </div>
        @endif

        {{-- T05 — Liste des articles publiés --}}
        @forelse($articles as $article)
            <article class="article-card">
                {{-- Image --}}
                @if($article->image)
                    <a href="{{ route('articles.show', $article) }}" class="card-img-link">
                        <img src="{{ $article->image_url }}" alt="{{ $article->titre }}" class="card-img">
                    </a>
                @endif

                <div class="card-body">
                    {{-- T05 — Catégorie --}}
                    <a href="{{ route('articles.index', ['categorie_id' => $article->categorie->id]) }}"
                       class="card-cat">
                        {{ $article->categorie->nom }}
                    </a>

                    {{-- T05 — Titre --}}
                    <h2 class="card-titre">
                        <a href="{{ route('articles.show', $article) }}">{{ $article->titre }}</a>
                    </h2>

                    {{-- T05 — Extrait --}}
                    <p class="card-extrait">{{ $article->extrait }}</p>

                    {{-- T05 — Auteur + date --}}
                    <div class="card-meta">
                        <div class="card-auteur">
                            <div class="auteur-initiale">{{ strtoupper(substr($article->auteur->name, 0, 1)) }}</div>
                            <span>{{ $article->auteur->name }}</span>
                        </div>
                        <span class="card-date">{{ $article->created_at->format('d/m/Y') }}</span>
                        <span class="card-coms">💬 {{ $article->commentaires_count ?? 0 }}</span>
                    </div>

                    <a href="{{ route('articles.show', $article) }}" class="card-lire">
                        Lire plus →
                    </a>
                </div>
            </article>
        @empty
            <div class="vide">
                <p style="font-size:2rem;">📭</p>
                <p>Aucun article publié pour le moment.</p>
                @auth
                    <a href="{{ route('articles.create') }}" class="btn-primary" style="margin-top:12px;display:inline-block;">
                         Publié Un Article
                    </a>
                @endauth
            </div>
        @endforelse

        {{-- T05/T06 — Pagination fonctionnelle --}}
        <div class="pagination-wrap">
            {{ $articles->links() }}
        </div>

    </div>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar">

        {{-- T06 — Filtrage par catégorie --}}
        <div class="widget">
            <h3 class="widget-title">📂 Catégories</h3>
            <ul class="cat-list">
                <li>
                    <a href="{{ route('articles.index') }}"
                       class="{{ !request('categorie_id') ? 'cat-active' : '' }}">
                        Tous les articles
                        <span class="cat-count">{{ $articles->total() }}</span>
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        {{-- T06 : clic sur catégorie → filtre + pagination maintenue --}}
                        <a href="{{ route('articles.index', ['categorie_id' => $cat->id]) }}"
                           class="{{ request('categorie_id') == $cat->id ? 'cat-active' : '' }}">
                            {{ $cat->nom }}
                            <span class="cat-count">{{ $cat->articles_publies_count ?? 0 }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Formulaire pour ajouter une nouvelle catégorie --}}
        <div class="widget widget-action">
            <h3 class="widget-title">➕ Nouvelle catégorie</h3>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="form-group">
                    <input type="text" name="nom" placeholder="Nom de la catégorie"
                           class="{{ $errors->has('nom') ? 'input-err' : '' }}"
                           value="{{ old('nom') }}" required>
                    @error('nom')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn-primary btn-block">Créer</button>
            </form>
        </div>

        @auth
            <div class="widget widget-action">
                <h3 class="widget-title">✦ Écrire un article</h3>
                <p>Partagez vos connaissances avec la communauté universitaire.</p>
                <a href="{{ route('articles.create') }}" class="btn-primary btn-block">
                    Nouvel article
                </a>
                <a href="{{ route('articles.mes-articles') }}" class="btn-link-sm">
                    Voir mes articles →
                </a>
            </div>
        @endauth

    </aside>
</div>
@endsection
