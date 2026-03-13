<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CitoyenFormRequest;
use App\Models\User;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class CitoyenController extends Controller
{
    // Affiche le formulaire d'inscription citoyen
    public function showregisterForm()
    {
        return view('auth.citoyen-register');
    }

    // Traite la soumission du formulaire d'inscription
    public function registrationForm(CitoyenFormRequest $request)
    {
        $data = $request->validated();

        try {
            // Normaliser les noms/emails
            $prenom = ucfirst(strtolower($data['prenom']));
            $nom = ucfirst(strtolower($data['nom']));
            $email = strtolower($data['email']);
            $phone = $data['phone'];

            // Création dans une transaction si vous voulez (simple create ici)
            $user = User::create([
                'prenom' => $prenom,
                'nom' => $nom,
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($data['password']),
                'role' => 'citoyen', // si la colonne existe (par défaut dans ta migration)
            ]);

            // Redirection vers la page de connexion avec message de succès
            // (pas de connexion automatique comme demandé par l'utilisateur)
            $redirect = route('citoyen-login');

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Votre compte a été créé avec succès. Veuillez vous connecter.',
                    'redirect' => $redirect,
                ], 201);
            }
            // Sinon rediriger vers la page de connexion avec message de session
            return redirect()->route('citoyen-login')->with('success', 'Votre compte a été créé avec succès. Veuillez vous connecter.');
        } catch (Exception $e) {
            Log::error('Erreur création citoyen: '.$e->getMessage());

            $message = 'Une erreur est survenue lors de l\'inscription.';

            if ($request->wantsJson() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Une erreur est survenue lors de l\'inscription.');
        }
    }

    // Dashboard citoyen (protégé)
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'citoyen') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $user = Auth::user();

        // Charger statistiques des demandes
        $base = Demande::query()
            ->ownedBy($user->id);

        $stats = [
            'total' => (clone $base)->count(),
            'en_attente' => (clone $base)->where('status', Demande::STATUS_EN_ATTENTE)->count(),
            'en_cours' => (clone $base)->where('status', Demande::STATUS_EN_COURS)->count(),
            'pieces_manquantes' => (clone $base)->where('status', Demande::STATUS_PIECES_MANQUANTES)->count(),
            'validee' => (clone $base)->whereIn('status', [Demande::STATUS_VALIDEE, Demande::STATUS_DISPONIBLE])->count(),
            'rejetee' => (clone $base)->where('status', Demande::STATUS_REJETEE)->count(),
        ];

        // Récentes demandes
        $recentDemandes = (clone $base)
            ->with('centre')
            ->latest()
            ->limit(5)
            ->get();

        return view('citoyen.dashboard', compact('user', 'stats', 'recentDemandes'));
    }
}
