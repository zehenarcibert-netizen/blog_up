<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────
// T05 + T06 — Accueil public (articles publiés + filtre catégorie)
// ──────────────────────────────────────────────────────
Route::get('/', [ArticleController::class, 'index'])->name('articles.index');

// T05 — Lire un article
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Créer une nouvelle catégorie
Route::post('/categories', [ArticleController::class, 'storeCategorie'])->name('categories.store');

// ──────────────────────────────────────────────────────
// T03 — Authentification (invités seulement)
// ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/inscription',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store']);

    Route::get('/connexion',    [LoginController::class, 'showForm'])->name('login');
    Route::post('/connexion',   [LoginController::class, 'store']);
});

Route::post('/deconnexion', [LoginController::class, 'destroy'])
     ->middleware('auth')
     ->name('logout');

// ──────────────────────────────────────────────────────
// Utilisateurs connectés
// ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // T04 — CRUD Articles
    Route::get('/mes-articles',                [ArticleController::class, 'mesArticles'])->name('articles.mes-articles');
    Route::get('/articles/creer/nouveau',      [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles',                   [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/modifier', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}',          [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}',       [ArticleController::class, 'destroy'])->name('articles.destroy');

    // T07 — Commentaires
    Route::post('/articles/{article}/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::delete('/commentaires/{commentaire}',    [CommentaireController::class, 'destroy'])->name('commentaires.destroy');

    // T08 — Profil
    Route::get('/profil',              [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil',              [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
