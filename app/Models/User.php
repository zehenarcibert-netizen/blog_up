<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // Un utilisateur a plusieurs articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Un utilisateur a plusieurs commentaires
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }
}
