<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    // T07 — Ajouter un commentaire
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'contenu' => 'required|string|min:2|max:1000',
        ], [
            'contenu.required' => 'Le commentaire ne peut pas être vide.',
            'contenu.min'      => 'Le commentaire doit faire au moins 2 caractères.',
        ]);

        Commentaire::create([
            'contenu'    => $request->contenu,
            'user_id'    => Auth::id(),
            'article_id' => $article->id,
        ]);

        return back()->with('succes', '💬 Commentaire ajouté !');
    }

    // T07 — Supprimer son propre commentaire
    public function destroy(Commentaire $commentaire)
    {
        // T07 : Un utilisateur peut supprimer uniquement ses propres commentaires
        if (Auth::id() !== $commentaire->user_id) {
            abort(403, 'Vous ne pouvez supprimer que vos propres commentaires.');
        }

        $commentaire->delete();

        return back()->with('succes', 'Commentaire supprimé.');
    }
}
