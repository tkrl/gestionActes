<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Citoyen\UpdateProfileRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        // Champs texte (colonnes toujours présentes)
        $user->nom = $data['nom'] ?? $user->nom;
        $user->prenom = $data['prenom'] ?? $user->prenom;
        $user->email = $data['email'] ?? $user->email;

        // Champs optionnels (seulement si colonnes existent)
        if (Schema::hasColumn('users', 'telephone') && isset($data['telephone'])) {
            $user->telephone = $data['telephone'];
        }
        
        if (Schema::hasColumn('users', 'adresse') && isset($data['adresse'])) {
            $user->adresse = $data['adresse'];
        }

        // Avatar (si colonne existe)
        if ($request->hasFile('avatar') && Schema::hasColumn('users', 'avatar_path')) {
            $path = $request->file('avatar')->store('public/avatars');
            $user->avatar_path = $path;
        }

        // Mot de passe (optionnel)
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('citoyen.profile.edit')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}
