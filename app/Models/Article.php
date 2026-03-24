<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'titre', 'contenu', 'image', 'video',
        'statut', 'user_id', 'categorie_id',
    ];

    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    // IMPORTANT : le nom de la méthode est scopePublie (sans accent)
    // mais Laravel l'appelle ->publié() — les deux doivent correspondre
    // Ici on utilise ->publié() SANS accent partout pour être cohérent
    public function scopePublie($query)
    {
        return $query->where('statut', 'publie')->latest();
    }

    public function getExtraitAttribute(): string
    {
        return Str::limit(strip_tags($this->contenu), 150);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/800x400/005C3A/ffffff?text=UP';
    }

    public function getVideoUrlAttribute(): ?string
    {
        return $this->video ? asset('storage/' . $this->video) : null;
    }
}
