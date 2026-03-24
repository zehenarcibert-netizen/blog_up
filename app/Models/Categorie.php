<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom'];

    public function articles()
    {
        return $this->hasMany(Article::class, 'categorie_id');
    }

    // Relation : articles publiés de cette catégorie
    public function articlesPublies()
    {
        return $this->articles()->where('statut', 'publie');
    }
}
