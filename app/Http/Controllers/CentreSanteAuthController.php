<?php

namespace App\Http\Controllers;

use App\Models\CentreSante;
use App\Models\User;
use App\Http\Requests\CentreSanteRegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CentreSanteAuthController extends Controller
{
    /**
     * Afficher le formulaire d'inscription du centre de santé
     */
    public function showRegister()
    {
        return view('auth.centre-sante-register');
    }

    /**
     * Traiter l'inscription du centre de santé
     */
    public function register(CentreSanteRegisterRequest $request)
    {
        try {
            // Créer l'utilisateur
            $user = User::create([
                'prenom' => 'Centre',
                'nom' => $request->nom,
                'email' => $request->email,
                'phone' => $request->telephone,
                'password' => Hash::make($request->password),
                'role' => 'sante',
            ]);

            // Créer le centre de santé avec Eloquent (maintenant que la base est propre)
            $centreSante = CentreSante::create([
                'nom' => $request->nom,
                'type' => $request->type,
                'code_agrement' => $request->code_agrement,
                'directeur' => $request->directeur,
                'region' => $request->region,
                'departement' => $request->departement,
                'ville' => $request->ville,
                'commune' => $request->commune,
                'quartier' => $request->quartier,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'status' => 'actif',
                'user_id' => $user->id,
            ]);

            // Log l'activité
            \Log::info('Centre de santé créé avec succès', [
                'centre_id' => $centreSante->id,
                'user_id' => $user->id,
                'nom' => $centreSante->nom,
            ]);

            // Rediriger vers la page de connexion avec message de succès
            return redirect()->route('centre-sante.login')
                ->with('success', 'Inscription réussie ! Veuillez vous connecter.');
        } catch (\Exception $e) {
            // Log l'erreur complète
            \Log::error('Erreur lors de l\'inscription du centre de santé', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Si l'utilisateur a été créé mais le centre non, supprimer l'utilisateur
            try {
                $user = User::where('email', $request->email)->first();
                if ($user && $user->role === 'sante') {
                    $user->delete();
                }
            } catch (\Exception $e2) {
                // Ignorer les erreurs de suppression
            }

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Une erreur est survenue lors de l\'inscription. ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire de connexion du centre de santé
     */
    public function showLogin()
    {
        return view('auth.centre-sante-login');
    }

    /**
     * Traiter la connexion du centre de santé
     */
    public function login(Request $request)
    {
        // Valider les données
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        try {
            // Vérifier si l'utilisateur existe et authentifier
            if (Auth::attempt($credentials)) {
                // Récupérer l'utilisateur authentifié
                $user = Auth::user();

                // Vérifier si c'est un utilisateur de centre de santé
                if ($user->role !== 'sante') {
                    Auth::logout();
                    return back()
                        ->with('error', 'Accès refusé. Vous n\'êtes pas autorisé.');
                }

                // Régénérer la session
                $request->session()->regenerate();

                // Log l'activité
                \Log::info('Connexion du centre de santé', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);

                // Récupérer le centre de santé associé
                $centreSante = CentreSante::where('user_id', $user->id)->first();
                $nomCentre = $centreSante ? $centreSante->nom : 'Centre de Santé';

                return redirect()->route('centre-sante.dashboard')
                    ->with('success', 'Bienvenue, ' . $nomCentre . '!');
            }

            // Authentification échouée
            \Log::warning('Tentative de connexion échouée pour centre de santé', [
                'email' => $request->email,
            ]);

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Email ou mot de passe incorrect.');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la connexion du centre de santé', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    /**
     * Afficher le tableau de bord du centre de santé
     */
    public function dashboard()
    {
        // Redirection vers le dashboard hospitalier
        return view('centers.dashboard');
    }

    /**
     * Déconnecter l'utilisateur
     */
    public function logout(Request $request)
    {
        \Log::info('Déconnexion du centre de santé', [
            'user_id' => Auth::id(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Vous avez été déconnecté.');
    }
}
