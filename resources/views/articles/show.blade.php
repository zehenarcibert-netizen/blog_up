@extends('layouts.app')
@section('titre', $article->titre)

@section('contenu')
<div class="container article-layout">

    {{-- ═══ ARTICLE PRINCIPAL ═══ --}}
    <article class="article-full">

        {{-- En-tête --}}
        <header class="article-header">
            {{-- T05 — Catégorie --}}
            <a href="{{ route('articles.index', ['categorie_id' => $article->categorie->id]) }}"
               class="article-cat-badge">
                {{ $article->categorie->nom }}
            </a>

            {{-- Statut brouillon (visible auteur seulement) --}}
            @if($article->statut === 'brouillon')
                <span class="badge-brouillon">✏️ Brouillon — non visible par le public</span>
            @endif

            <h1>{{ $article->titre }}</h1>

            {{-- T05 — Auteur et date --}}
            <div class="article-meta">
                <div class="meta-auteur">
                    <div class="auteur-initiale-lg">{{ strtoupper(substr($article->auteur->name, 0, 1)) }}</div>
                    <div>
                        <strong>{{ $article->auteur->name }}</strong>
                        <span>{{ $article->created_at->format('d F Y') }}</span>
                    </div>
                </div>

                {{-- Actions auteur --}}
                @auth
                    @if(Auth::id() === $article->user_id)
                        <div class="article-actions">
                            <a href="{{ route('articles.edit', $article) }}" class="btn-sm-outline">
                                ✏️ Modifier
                            </a>
                            <form method="POST" action="{{ route('articles.destroy', $article) }}"
                                  onsubmit="return confirm('Supprimer cet article définitivement ?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-danger">🗑️ Supprimer</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </header>

        {{-- Image de couverture --}}
        @if($article->image)
            <div class="article-cover">
                <img src="{{ $article->image_url }}" alt="{{ $article->titre }}">
            </div>
        @endif

        {{-- Vidéo --}}
        @if($article->video)
            <div class="article-video">
                <h4>🎬 Vidéo</h4>
                <video controls>
                    <source src="{{ $article->video_url }}" type="video/mp4">
                    Votre navigateur ne supporte pas la vidéo HTML5.
                </video>
            </div>
        @endif

        {{-- T05 — Contenu complet --}}
        <div class="article-body">
            {!! nl2br(e($article->contenu)) !!}
        </div>

        {{-- Pied d'article --}}
        <div class="article-footer">
            <a href="{{ route('articles.index', ['categorie_id' => $article->categorie->id]) }}"
               class="article-cat-badge">
                {{ $article->categorie->nom }}
            </a>
            <a href="{{ route('articles.index') }}" class="btn-link">← Retour au blog</a>
        </div>

        {{-- ═══════════════════════════════ --}}
        {{-- T07 — SECTION COMMENTAIRES    --}}
        {{-- ═══════════════════════════════ --}}
        <section class="commentaires">

            <h2 class="section-titre">
                💬 Commentaires
                <span class="nb-com">{{ $article->commentaires->count() }}</span>
            </h2>

            {{-- T07 — Liste des commentaires avec auteur et date --}}
            @forelse($article->commentaires as $com)
                <div class="com-item">
                    <div class="com-avatar">{{ strtoupper(substr($com->auteur->name, 0, 1)) }}</div>
                    <div class="com-content">
                        <div class="com-header">
                            {{-- T07 — Nom de l'auteur --}}
                            <strong>{{ $com->auteur->name }}</strong>
                            {{-- T07 — Date --}}
                            <span class="com-date">{{ $com->created_at->format('d/m/Y à H:i') }}</span>
                            {{-- T07 — Supprimer son propre commentaire --}}
                            @auth
                                @if(Auth::id() === $com->user_id)
                                    <form method="POST" action="{{ route('commentaires.destroy', $com) }}"
                                          style="display:inline"
                                          onsubmit="return confirm('Supprimer ce commentaire ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-com-del">Supprimer</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                        <p>{{ $com->contenu }}</p>
                    </div>
                </div>
            @empty
                <p class="com-vide">Aucun commentaire. Soyez le premier à commenter !</p>
            @endforelse

            {{-- T07 — Formulaire d'ajout de commentaire (connectés seulement) --}}
            @auth
                <form method="POST" action="{{ route('commentaires.store', $article) }}" class="com-form">
                    @csrf
                    <h3>Laisser un commentaire</h3>
                    <div class="form-group">
                        <label for="contenu">Votre commentaire</label>
                        <textarea id="contenu" name="contenu" rows="4"
                                  placeholder="Partagez votre avis…"
                                  required>{{ old('contenu') }}</textarea>
                        @error('contenu')
                            <span class="field-err">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary">Publier le commentaire</button>
                </form>
            @else
                <div class="com-login">
                    <a href="{{ route('login') }}">Connectez-vous</a> pour laisser un commentaire.
                </div>
            @endauth

        </section>
    </article>

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar">
        <div class="widget">
            <h3 class="widget-title">📂 Catégories</h3>
            <ul class="cat-list">
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('articles.index', ['categorie_id' => $cat->id]) }}">
                            {{ $cat->nom }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="widget">
            <a href="{{ route('articles.index') }}" class="btn-primary btn-block">
                ← Tous les articles
            </a>
        </div>
    </aside>
</div>
@endsection
