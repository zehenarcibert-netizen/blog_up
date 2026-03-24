<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // T08 — Page profil
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    // T08 — Modifier nom et email
    public function update(Request $request)
    {
        $user = Auth::user();

        // T08 : email unique (sauf pour l'utilisateur lui-même)
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required'  => 'Le nom est obligatoire.',
            'email.required' => "L'email est obligatoire.",
            'email.email'    => "L'email n'est pas valide.",
            'email.unique'   => 'Cet email est déjà utilisé par un autre compte.',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('succes', '✅ Profil mis à jour !');
    }

    // T08 — Modifier le mot de passe
    public function updatePassword(Request $request)
    {
        // T08 : mot de passe min 8 caractères
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.min'              => 'Le nouveau mot de passe doit faire au moins 8 caractères.',
            'password.confirmed'        => 'Les nouveaux mots de passe ne correspondent pas.',
        ]);

        $user = Auth::user();

        // Vérifier l'ancien mot de passe
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('succes', '🔒 Mot de passe modifié avec succès !');
    }
}
