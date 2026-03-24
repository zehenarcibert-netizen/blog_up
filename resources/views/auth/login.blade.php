@extends('layouts.app')
@section('titre', 'Connexion')

@section('contenu')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Université de Parakou">
            </div>
            <h1>Connexion</h1>
            <p>Blog de l'Université de Parakou</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="{{ $errors->has('email') ? 'input-err' : '' }}" placeholder="votre@email.com">
                @error('email')<span class="field-err">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required
                       class="{{ $errors->has('password') ? 'input-err' : '' }}" placeholder="••••••••">
                @error('password')<span class="field-err">{{ $message }}</span>@enderror
            </div>
            <div class="form-group form-check">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn-full">Se connecter</button>
        </form>

        <p class="auth-link">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
    </div>
</div>
@endsection
