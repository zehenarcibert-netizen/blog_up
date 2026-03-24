@extends('layouts.app')
@section('titre', 'Modifier le profil')

@section('contenu')
<div class="container form-page">
    <div class="form-card">

        <div class="form-card-header">
            <h1>👤 Modifier mon profil</h1>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            {{-- Nom --}}
            <div class="form-group">
                <label for="name">Nom <span class="req">*</span></label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}" required
                       class="{{ $errors->has('name') ? 'input-err' : '' }}">
                @error('name')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}" required
                       class="{{ $errors->has('email') ? 'input-err' : '' }}">
                @error('email')<span class="field-err">{{ $message }}</span>@enderror
            </div>

            {{-- Boutons --}}
            <div class="form-actions">
                <a href="/" class="btn-sm-outline">Annuler</a>
                <button type="submit" class="btn-primary">✅ Enregistrer</button>
            </div>
        </form>
@endsection
