@extends('layouts.app')
@section('titre', 'Inscription')

@section('contenu')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">UP</div>
            <h1>Créer un compte</h1>
            <p>Rejoignez la communauté de l'Université de Parakou</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nom complet</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}" required autofocus
                       class="{{ $errors->has('name') ? 'input-err' : '' }}"
                       placeholder="Ex : Koffi Mensah">
                @error('name')
                    <span class="field-err">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" required
                       class="{{ $errors->has('email') ? 'input-err' : '' }}"
                       placeholder="votre@email.com">
                @error('email')
                    <span class="field-err">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe <small>(minimum 8 caractères)</small></label>
                <input type="password" id="password" name="password" required
                       class="{{ $errors->has('password') ? 'input-err' : '' }}"
                       placeholder="••••••••">
                @error('password')
                    <span class="field-err">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn-full">Créer mon compte</button>
        </form>

        <p class="auth-link">
            Déjà un compte ?
            <a href="{{ route('login') }}">Se connecter</a>
        </p>
    </div>
</div>
@endsection
