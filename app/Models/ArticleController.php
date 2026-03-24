<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    // ════════════════════════════════════════════════════
    // Créer une nouvelle catégorie
    // ════════════════════════════════════════════════════
    public function storeCategorie(Request $request)
    {
    $data = $request->validate([
    'titre'        => 'required|string|max:255',
    'contenu'      => 'required|string|min:10',
    'categorie_id' => 'nullable|exists:categories,id',
    'nouvelle_categorie' => 'nullable|string|max:100',
    'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    'video'        => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
    'statut'       => 'required|in:brouillon,publie',
]);
// Si l'utilisateur ajoute une nouvelle catégorie
if ($request->filled('nouvelle_categorie')) {

    $categorie = Categorie::firstOrCreate([
        'nom' => $request->nouvelle_categorie
    ]);

    $data['categorie_id'] = $categorie->id;
}
        Categorie::create($data);

        return back()->with('succes', '✅ Catégorie créée avec succès !');
    }

    // ════════════════════════════════════════════════════
    // T05 + T06 — Page d'accueil
    // Articles publiés, paginés 5/page, filtrables par catégorie
    // ════════════════════════════════════════════════════
    public function index(Request $request)
    {
        $query = Article::with(['auteur', 'categorie'])->publie();

        // T06 — Filtrage par catégorie
        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->categorie_id);
        }

        // T05 — 5 articles par page
        $articles   = $query->paginate(5)->withQueryString();
        $categories = Categorie::withCount('articlesPublies')->get();

        // Catégorie sélectionnée (pour afficher le titre du filtre)
        $categorieActive = $request->filled('categorie_id')
            ? Categorie::find($request->categorie_id)
            : null;

        return view('articles.index', compact('articles', 'categories', 'categorieActive'));
    }

    // ════════════════════════════════════════════════════
    // T05 — Lire un article complet
    // ════════════════════════════════════════════════════
    public function show(Article $article)
    {
        // N'afficher les brouillons qu'à leur auteur
        if ($article->statut !== 'publie' && Auth::id() !== $article->user_id) {
            abort(404);
        }

        $article->load(['auteur', 'categorie', 'commentaires.auteur']);
        $categories = Categorie::all();

        return view('articles.show', compact('article', 'categories'));
    }

    // ════════════════════════════════════════════════════
    // T04 — Tableau de bord : mes articles
    // ════════════════════════════════════════════════════
    public function mesArticles()
    {
        $articles = Article::where('user_id', Auth::id())
                           ->with('categorie')
                           ->latest()
                           ->paginate(10);

        $nb_publies    = Article::where('user_id', Auth::id())->where('statut', 'publie')->count();
        $nb_brouillons = Article::where('user_id', Auth::id())->where('statut', 'brouillon')->count();

        return view('articles.mes-articles', compact('articles', 'nb_publies', 'nb_brouillons'));
    }

    // ════════════════════════════════════════════════════
    // T04 — Formulaire de création
    // ════════════════════════════════════════════════════
    public function create()
    {
        $categories = Categorie::all();
        return view('articles.create', compact('categories'));
    }

    // ════════════════════════════════════════════════════
    // T04 — Enregistrer un nouvel article
    // ════════════════════════════════════════════════════
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'        => 'required|string|max:255',
            'contenu'      => 'required|string|min:10',
            'categorie_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'video'        => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
            'statut'       => 'required|in:brouillon,publie',
        ], [
            'titre.required'        => 'Le titre est obligatoire.',
            'contenu.required'      => 'Le contenu est obligatoire.',
            'contenu.min'           => 'Le contenu doit faire au moins 10 caractères.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'image.image'           => 'Le fichier doit être une image.',
            'image.max'             => 'L\'image ne doit pas dépasser 4 Mo.',
            'video.max'             => 'La vidéo ne doit pas dépasser 50 Mo.',
        ]);

        // Stocker l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles/images', 'public');
        }

        // Stocker la vidéo
        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('articles/videos', 'public');
        }

        $data['user_id'] = Auth::id();

        Article::create($data);

        return redirect()->route('articles.mes-articles')
                         ->with('succes', '✅ Article créé avec succès !');
    }

    // ════════════════════════════════════════════════════
    // T04 — Formulaire de modification
    // ════════════════════════════════════════════════════
    public function edit(Article $article)
    {
        // T04 : Seul l'auteur peut modifier
        if (Auth::id() !== $article->user_id) {
            abort(403, 'Vous ne pouvez pas modifier les articles des autres.');
        }

        $categories = Categorie::all();
        return view('articles.edit', compact('article', 'categories'));
    }

    // ════════════════════════════════════════════════════
    // T04 — Mettre à jour un article
    // ════════════════════════════════════════════════════
    public function update(Request $request, Article $article)
    {
        // T04 : Seul l'auteur peut modifier
        if (Auth::id() !== $article->user_id) {
            abort(403, 'Vous ne pouvez pas modifier les articles des autres.');
        }
    $data = $request->validate([
    'titre'        => 'required|string|max:255',
    'contenu'      => 'required|string|min:10',
    'categorie_id' => 'nullable|exists:categories,id',
    'nouvelle_categorie' => 'nullable|string|max:100',
    'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    'video'        => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
    'statut'       => 'required|in:brouillon,publie',
]);

if ($request->filled('nouvelle_categorie')) {

    $categorie = Categorie::firstOrCreate([
        'nom' => $request->nouvelle_categorie
    ]);

    $data['categorie_id'] = $categorie->id;
}
        if ($request->hasFile('image')) {
            if ($article->image) Storage::disk('public')->delete($article->image);
            $data['image'] = $request->file('image')->store('articles/images', 'public');
        }

        if ($request->hasFile('video')) {
            if ($article->video) Storage::disk('public')->delete($article->video);
            $data['video'] = $request->file('video')->store('articles/videos', 'public');
        }

        $article->update($data);

        return redirect()->route('articles.mes-articles')
                         ->with('succes', '✅ Article mis à jour !');
    }

    // ════════════════════════════════════════════════════
    // T04 — Supprimer un article
    // ════════════════════════════════════════════════════
    public function destroy(Article $article)
    {
        // T04 : Seul l'auteur peut supprimer
        if (Auth::id() !== $article->user_id) {
            abort(403, 'Vous ne pouvez pas supprimer les articles des autres.');
        }

        if ($article->image) Storage::disk('public')->delete($article->image);
        if ($article->video) Storage::disk('public')->delete($article->video);

        $article->delete();

        return redirect()->route('articles.mes-articles')
                         ->with('succes', '🗑️ Article supprimé.');
    }
}
