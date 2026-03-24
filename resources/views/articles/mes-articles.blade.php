@extends('layouts.app')
@section('titre', 'Mes Articles')

@section('contenu')
<div class="container dashboard">

    {{-- ════ EN-TÊTE DASHBOARD avec image 1 (sceau UP) ════ --}}
    <div class="dash-hero">
        <img src="{{ asset('images/news-default.png') }}" alt="Université de Parakou" class="dash-hero-img">
        <div class="dash-hero-text">
            <h1>📝 Mes Articles</h1>
            <p>Bonjour <strong>{{ Auth::user()->name }}</strong>, gérez vos publications</p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn-primary">+ Nouvel article</a>
    </div>

    {{-- ════ STATISTIQUES ════ --}}
    <div class="stats-row">
        <div class="stat-box">
            <span class="stat-num">{{ $nb_publies + $nb_brouillons }}</span>
            <span class="stat-label">Total</span>
        </div>
        <div class="stat-box stat-vert">
            <span class="stat-num">{{ $nb_publies }}</span>
            <span class="stat-label">✅ Publiés</span>
        </div>
        <div class="stat-box stat-or">
            <span class="stat-num">{{ $nb_brouillons }}</span>
            <span class="stat-label">✏️ Brouillons</span>
        </div>
    </div>

    {{-- ════ TABLEAU ARTICLES ════ --}}
    <div class="dash-card">
        @if($articles->isEmpty())
            <div class="vide">
                <img src="{{ asset('images/news-default.png') }}" style="width:80px;opacity:.3;margin-bottom:12px;">
                <p>Vous n'avez pas encore d'articles.</p>
                <a href="{{ route('articles.create') }}" class="btn-primary" style="margin-top:12px;display:inline-block;">
                    Publié article
                </a>
            </div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($articles as $article)
                    <tr>
                        <td>
                            <img src="{{ $article->image ? asset('storage/'.$article->image) : asset('images/news-default.png') }}"
                                 alt="" class="table-thumb">
                        </td>
                        <td class="td-titre">
                            <strong>{{ Str::limit($article->titre, 45) }}</strong>
                        </td>
                        <td>
                            <span class="badge-cat cat-color-{{ ($article->categorie->id % 5) + 1 }}">
                                {{ $article->categorie->nom }}
                            </span>
                        </td>
                        <td>
                            @if($article->statut === 'publie')
                                <span class="badge badge-publie">✅ Publié</span>
                            @else
                                <span class="badge badge-brouillon">✏️ Brouillon</span>
                            @endif
                        </td>
                        <td class="td-date">{{ $article->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="td-actions">
                                <a href="{{ route('articles.show', $article) }}" class="btn-sm-outline" title="Voir">👁</a>
                                <a href="{{ route('articles.edit', $article) }}" class="btn-sm-outline" title="Modifier">✏️</a>
                                <form method="POST" action="{{ route('articles.destroy', $article) }}"
                                      onsubmit="return confirm('Supprimer cet article définitivement ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-sm-danger" title="Supprimer">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="pagination-wrap">{{ $articles->links() }}</div>
        @endif
    </div>
</div>
@endsection
