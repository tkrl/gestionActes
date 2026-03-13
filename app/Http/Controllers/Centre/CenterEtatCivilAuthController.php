<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\User;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CenterEtatCivilAuthController extends Controller
{
    /**
     * Afficher le formulaire d'enregistrement du centre d'état civil (ADMIN SEULEMENT)
     * GET /centre-etat-civil/register
     */
    public function showRegister()
    {
        // Vérifier que l'utilisateur est admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès refusé. Seul un administrateur peut enregistrer un centre d\'état civil.');
        }

        return view('auth.centre-etat-civil-register');
    }

    /**
     * Traiter l'enregistrement simplifié du centre d'état civil (ADMIN SEULEMENT)
     * POST /centre-etat-civil/register
     */
    public function storeRegister(Request $request)
    {
        try {
            // Vérifier que l'utilisateur est admin
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                Log::warning('Tentative d\'enregistrement centre par non-admin');
                return redirect()->route('home')->with('error', 'Accès refusé. Seul un administrateur peut enregistrer un centre d\'état civil.');
            }

            // Validation des données simplifiées sans mot de passe
            $validated = $request->validate([
                'code_centre' => [
                    'required',
                    'string',
                    'regex:/^[A-Z]{2}[0-9]{4}$/',
                    'unique:centres,center_code',
                    'max:6'
                ],
                'nom_centre' => 'required|string|min:3|max:255',
                'type_centre' => 'required|in:mairie,antenne,cour',
                'region' => 'required|string|max:100',
                'departement' => 'required|string|max:100',
                'commune' => 'required|string|max:100',
            ], [
                'code_centre.required' => 'Le code du centre est obligatoire.',
                'code_centre.regex' => 'Format invalide. Utilisez 2 lettres + 4 chiffres (ex: YD3001).',
                'code_centre.unique' => 'Ce code de centre est déjà enregistré.',
                'nom_centre.required' => 'Le nom du centre est obligatoire.',
                'type_centre.required' => 'Veuillez sélectionner un type de centre.',
                'region.required' => 'Veuillez sélectionner une région.',
                'departement.required' => 'Veuillez sélectionner un département.',
                'commune.required' => 'Veuillez sélectionner une commune.',
            ]);

            // Créer le centre d'état civil (sans utilisateur, sans mot de passe)
            $centre = Centre::create([
                'center_code' => strtoupper($validated['code_centre']),
                'center_name' => $validated['nom_centre'],
                'center_type' => $validated['type_centre'],
                'region' => $validated['region'],
                'departement' => $validated['departement'],
                'commune' => $validated['commune'],
                'status' => 'en_attente', // Sera activé après approbation admin
            ]);

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'centre_etat_civil_registration',
                'description' => "Enregistrement du centre d'état civil par admin: {$validated['nom_centre']} ({$validated['code_centre']})",
                'ip_address' => $request->ip(),
            ]);

            Log::info('Centre d\'état civil enregistré avec succès par admin', [
                'admin_id' => Auth::id(),
                'centre_id' => $centre->id,
                'code' => $validated['code_centre'],
                'type' => $validated['type_centre'],
            ]);

            // Rediriger vers une page de confirmation
            return redirect()
                ->route('centre-etat-civil.confirmation')
                ->with('success', "Le centre d'état civil a été enregistré avec succès!")
                ->with('centre_code', $validated['code_centre']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'enregistrement du centre d\'état civil', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Page de confirmation après enregistrement
     * GET /centre-etat-civil/confirmation
     */
    public function showConfirmation()
    {
        return view('auth.centre-etat-civil-confirmation');
    }

    /**
     * Afficher le formulaire de définition du mot de passe pour le premier accès
     * GET /centre-etat-civil/set-password/{user}
     */
    public function showSetPasswordForm($user)
    {
        $u = User::find($user);
        if (!$u || !in_array($u->role, ['centre-etat-civil', 'officier'])) {
            return redirect()->route('centre-etat-civil.login')->with('error', 'Compte introuvable.');
        }

        // Si l'utilisateur n'a pas besoin de définir un mot de passe, rediriger
        if (empty($u->password_needs_reset) && !empty($u->password)) {
            return redirect()->route('centre-etat-civil.login')->with('info', 'Le compte a déjà un mot de passe défini.');
        }

        return view('auth.centre-set-password', ['user' => $u]);
    }

    /**
     * Traiter la définition du mot de passe de premier accès
     * POST /centre-etat-civil/set-password
     */
    public function setPassword(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::find($validated['user_id']);
        if (!$user || !in_array($user->role, ['centre-etat-civil', 'officier'])) {
            return back()->with('error', 'Compte introuvable.');
        }

        // Mise à jour du mot de passe et suppression du flag
        $user->password = Hash::make($validated['password']);
        $user->password_needs_reset = false;
        $user->save();

        LogActivity::create([
            'user_id' => $user->id,
            'action' => 'first_password_set',
            'description' => 'Mot de passe défini lors du premier accès',
            'ip_address' => $request->ip(),
        ]);

        // Connecter l'utilisateur et rediriger vers le dashboard
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('centre.dashboard')->with('success', 'Mot de passe enregistré. Bienvenue.');
    }

    /**
     * Afficher la page de connexion des centres d'état civil
     * GET /centre-etat-civil/login
     */
    public function showLoginForm()
    {
        // Si déjà authentifié, rediriger vers le dashboard
        if (Auth::check() && in_array(Auth::user()->role, ['centre-etat-civil', 'officier'])) {
            return redirect()->route('centre.dashboard');
        }

        // Récupérer tous les centres actifs
        $centres = Centre::where('status', 'actif')
            ->select('id', 'center_code', 'center_name', 'center_type', 'commune', 'user_id')
            ->orderBy('center_code')
            ->get();

        return view('auth.centre-etat-civil-login-simple', ['centres' => $centres]);
    }

    /**
     * Traiter la connexion des centres d'état civil
    * POST /centre-etat-civil/login
    *
    * Champs requis: code_centre, nom_centre
    * (PAS de mot de passe - seul l'admin peut enregistrer)
     */
    public function login(Request $request)
    {
        try {
            // Validation des données AVEC mot de passe
            $validated = $request->validate([
                'code_centre' => 'required|string|min:2|max:50',
                'password'    => 'required|string|min:8',
            ], [
                'code_centre.required' => 'Le code du centre est obligatoire.',
                'code_centre.min'      => 'Le code doit contenir au moins 2 caractères.',
                'password.required'    => 'Le mot de passe est obligatoire.',
                'password.min'         => 'Le mot de passe doit contenir au moins 8 caractères.',
            ]);

            // debugging helper: if ?debug=1 append, return JSON of everything we try
            if ($request->query('debug')) {
                $code = strtoupper($validated['code_centre']);
                $nomCentre = trim($validated['nom_centre']);
                $centre = Centre::where('center_code', $code)->first();
                $user = $centre && $centre->user_id ? User::find($centre->user_id) : null;
                return response()->json([
                    'validated' => $validated,
                    'centre' => $centre,
                    'user' => $user,
                ]);
            }

            // Chercher le centre avec le code, nom et commune (comparaison insensible à la casse)
            // log attempt values for debugging
            Log::debug('Centre login attempt', [
                'input_code' => $validated['code_centre'],
                'input_name' => $validated['nom_centre'],
                'ip' => $request->ip(),
            ]);

            $code = strtoupper($validated['code_centre']);
            $password = $validated['password'];
            // pas de commune requise pour l'authentification

            // tenter connexion par identifiants (code/password)
            if (Auth::attempt(['username' => $code, 'password' => $password])) {
                $user = Auth::user();
                if (!in_array($user->role, ['centre-etat-civil','officier'])) {
                    Auth::logout();
                    return back()->with('error','Rôle invalide pour ce compte.');
                }

                // vérifie blocage
                if ($user->is_blocked) {
                    Auth::logout();
                    return back()->with('error','Ce compte a été bloqué. Contactez l\'administrateur.');
                }

                $request->session()->regenerate();
                LogActivity::create([
                    'user_id' => $user->id,
                    'action' => 'centre_login',
                    'description' => "Connexion par mot de passe: {$code}",
                    'ip_address' => $request->ip(),
                ]);
                return redirect()->route('centre.dashboard')->with('success','Connexion réussie.');
            }

            // si échec password, on arrête ici
            Log::warning('Échec auth password centre', ['code'=>$code]);
            return back()->with('error','Code ou mot de passe incorrect.');

            // Rechercher d'abord par code, puis comparer les noms/communes en PHP
            $centre = Centre::where('center_code', $code)->first();

            // Normalisation simple: retirer accents, minuscules, supprimer caractères non alphanumériques
            $normalize = function ($s) {
                if ($s === null) return '';
                $s = trim((string)$s);
                $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
                $s = mb_strtolower($s);
                $s = preg_replace('/[^a-z0-9]+/u', '', $s);
                return $s;
            };

            $inputName = $normalize($nomCentre);

            $matched = false;
            if ($centre) {
                $candidates = [];
                $candidates[] = $centre->center_name;
                $candidates[] = $centre->townhall_name;
                $candidates[] = $centre->nom;
                $candidates[] = $centre->office_name;

                foreach ($candidates as $cand) {
                    if ($inputName !== '' && $normalize($cand) === $inputName) {
                        $matched = true;
                        break;
                    }
                }

                // Pas de vérification de la commune requise: nom + code suffisent
            }

            if (!$matched) {
                Log::warning('Tentative de connexion centre introuvable', [
                    'code' => $validated['code_centre'],
                    'nom' => $validated['nom_centre'],
                ]);
                return back()
                    ->withInput($request->except('password'))
                    ->with('error', 'Les informations du centre ne correspondent pas. Vérifiez que votre centre est enregistré.');
            }

            if (!$centre) {
                Log::warning('Tentative de connexion centre introuvable', [
                    'code' => $validated['code_centre'],
                    'nom' => $validated['nom_centre'],
                ]);
                return back()
                    ->withInput($request->except('password'))
                    ->with('error', 'Les informations du centre ne correspondent pas. Vérifiez que votre centre est enregistré.');
            }

            // Vérifier que le centre est actif et a un User associé
            if ($centre->status !== 'actif') {
                Log::warning('Tentative de connexion centre non actif', ['centre_id' => $centre->id, 'status' => $centre->status]);
                return back()
                    ->withInput($request->except('password'))
                    ->with('error', 'Ce centre n\'est pas encore activé. Contactez l\'administrateur.');
            }

            // Vérifier que le centre a un User associé. Si non, créer automatiquement
            if (!$centre->user_id) {
                Log::info('Aucun user lié au centre — création automatique en cours', ['centre_id' => $centre->id]);

                // Générer un username basé sur le code (unique si nécessaire)
                $baseUsername = $code;
                $username = $baseUsername;
                $suf = 0;
                while (User::where('username', $username)->exists()) {
                    $suf++;
                    $username = $baseUsername . $suf;
                }

                // Mot de passe aléatoire
                try {
                    $plainPassword = substr(bin2hex(random_bytes(6)), 0, 12);
                } catch (\Exception $e) {
                    $plainPassword = substr(sha1(time() . $username), 0, 12);
                }

                // split centre name into prenom/nom if desired, otherwise store in prenom
                $centreName = $centre->center_name ?? $centre->center_code;
                $newUser = User::create([
                    'username' => $username,
                    'password' => Hash::make($plainPassword),
                    'role' => 'centre-etat-civil',
                    'is_blocked' => 0,
                    'prenom' => $centreName,
                    'nom' => '',
                    'email' => $centre->email ?? null,
                    'phone' => $centre->phone ?? '',
                ]);

                // Lier et sauvegarder
                $centre->user_id = $newUser->id;
                $centre->save();

                LogActivity::create([
                    'user_id' => Auth::id() ?? $newUser->id,
                    'action' => 'auto_create_user_for_centre',
                    'description' => "Utilisateur créé automatiquement pour le centre {$centre->center_code} (username: {$username})",
                    'ip_address' => $request->ip(),
                ]);

                Log::info('Utilisateur créé et associé au centre', ['centre_id' => $centre->id, 'user_id' => $newUser->id, 'username' => $username]);

                // préparer $user pour la suite
                $user = $newUser;
            }

            // Récupérer l'utilisateur
            $user = User::find($centre->user_id);

            if (!$user) {
                Log::warning('Utilisateur associé non trouvé', ['centre_id' => $centre->id]);
                return back()
                    ->with('error', 'Erreur lors de la récupération du compte. Contactez l\'administrateur.');
            }

            // Vérifier que le compte n'est pas bloqué
            if ($user->is_blocked) {
                Log::warning('Tentative de connexion compte bloqué', ['user_id' => $user->id]);
                return back()
                    ->with('error', 'Ce compte a été bloqué. Contactez l\'administrateur.');
            }

            // Connexion réussie (SANS mot de passe)
            Auth::login($user);
            $request->session()->regenerate();

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => $user->id,
                'action' => 'centre_login',
                'description' => "Connexion du centre d'état civil: {$centre->center_code}",
                'ip_address' => $request->ip(),
            ]);

            Log::info('Connexion centre d\'état civil réussie', [
                'user_id' => $user->id,
                'centre_id' => $centre->id,
                'code' => $centre->center_code,
            ]);

            return redirect()
                ->route('centre.dashboard')
                ->with('success', 'Connexion réussie. Bienvenue ' . ($centre->center_name ?? $centre->center_code));

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Erreur lors de la connexion centre d\'état civil', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Une erreur est survenue lors de la connexion.');
        }
    }

    /**
     * API: Vérifier la disponibilité du code du centre
     * POST /centre-etat-civil/api/check-code
     */
    public function checkCodeAvailability(Request $request)
    {
        try {
            $code = $request->input('code_centre');

            if (!$code) {
                return response()->json(['available' => false, 'message' => 'Code requis']);
            }

            // Vérifier que le code respecte le format
            if (!preg_match('/^[A-Z]{2}[0-9]{4}$/', $code)) {
                return response()->json(['available' => false, 'message' => 'Format invalide']);
            }

            // Vérifier l'unicité
            $exists = Centre::where('center_code', strtoupper($code))->exists();

            return response()->json([
                'available' => !$exists,
                'message' => $exists ? 'Ce code est déjà utilisé' : 'Code disponible'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification du code', ['error' => $e->getMessage()]);
            return response()->json(['available' => false, 'message' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Traiter l'enregistrement/login du centre d'état civil
     * POST /centre-etat-civil/login
     */
    public function register(Request $request)
    {
        try {
            // Validation des données
            $validator = $this->validateCenterData($request);

            if ($validator->fails()) {
                Log::warning('Validation échouée lors de l\'enregistrement du centre d\'état civil', [
                    'errors' => $validator->errors()->toArray(),
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Erreurs de validation',
                        'errors' => $validator->errors(),
                    ], 422);
                }

                return back()
                    ->withErrors($validator)
                    ->withInput($request->except('password', 'password_secondary'))
                    ->with('error', 'Veuillez corriger les erreurs du formulaire.');
            }

            // Vérifier si le code du centre est unique
            if (Centre::where('center_code', strtoupper($request->code))->exists()) {
                Log::warning('Tentative d\'enregistrement avec code existant', [
                    'code' => $request->code,
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce code de centre existe déjà.',
                    ], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', 'Ce code de centre existe déjà. Contactez l\'administrateur.')
                    ->withErrors(['code' => 'Code existant']);
            }

            // Vérifier si le username est unique
            $username = strtoupper($request->username ?? $request->username_secondary);
            if (User::where('username', $username)->exists()) {
                Log::warning('Tentative d\'enregistrement avec username existant', [
                    'username' => $username,
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce nom d\'utilisateur existe déjà.',
                    ], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', 'Ce nom d\'utilisateur existe déjà. Veuillez en choisir un autre.')
                    ->withErrors(['username' => 'Username existant']);
            }

            // Créer l'utilisateur
            $password = $request->password ?? $request->password_secondary;
            $user = User::create([
                'prenom' => 'Centre',
                'nom' => $request->nom,
                'email' => 'centre.' . strtolower(str_replace(' ', '.', $request->code)) . '@monacte.cm',
                'username' => $username,
                'password' => Hash::make($password),
                'phone' => null,
                'role' => 'centre-etat-civil',
                'is_blocked' => false,
                'email_verified_at' => now(),
            ]);

            // Déterminer le type de centre
            $agentRole = $request->agent_role ?? $request->agent_role_secondary;
            $centerType = $request->type;

            // Créer le centre d'état civil
            if ($centerType === 'primary') {
                $centre = Centre::create([
                    'center_code' => strtoupper($request->code),
                    'center_type' => 'primary',
                    'username' => $username,
                    'password' => Hash::make($password),
                    'agent_role' => $agentRole,
                    'townhall_name' => $request->townhall_name,
                    'municipality' => $request->municipality,
                    'approval_number' => $request->approval_number,
                    'region' => $request->region,
                    'city' => $request->city,
                    'office_name' => null,
                    'primary_center_id' => null,
                    'neighborhood' => null,
                    'user_id' => $user->id,
                    'status' => 'actif',
                ]);
            } else {
                // Centre secondaire - hériter la municipality et commune du centre primaire
                $primaryCentre = Centre::find($request->primary_center_id);

                $centre = Centre::create([
                    'center_code' => strtoupper($request->code),
                    'center_type' => 'secondary',
                    'username' => $username,
                    'password' => Hash::make($password),
                    'agent_role' => $agentRole,
                    'townhall_name' => null,
                    'municipality' => $primaryCentre ? $primaryCentre->municipality : null,
                    'commune' => $primaryCentre ? $primaryCentre->commune : null,
                    'approval_number' => null,
                    'region' => $primaryCentre ? $primaryCentre->region : null,
                    'city' => $primaryCentre ? $primaryCentre->city : null,
                    'office_name' => $request->office_name,
                    'primary_center_id' => $request->primary_center_id,
                    'neighborhood' => $request->neighborhood,
                    'user_id' => $user->id,
                    'status' => 'actif',
                ]);
            }

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => $user->id,
                'action' => 'centre_registration',
                'description' => "Enregistrement du centre d'état civil: {$request->nom} ({$request->code})",
                'ip_address' => $request->ip(),
            ]);

            Log::info('Centre d\'état civil enregistré avec succès', [
                'centre_id' => $centre->id,
                'user_id' => $user->id,
                'code' => $request->code,
                'type' => $centerType,
            ]);

            // Authentifier l'utilisateur
            Auth::login($user);
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Enregistrement et authentification réussis.',
                    'redirect' => route('centre.dashboard'),
                ], 201);
            }

            return redirect()
                ->route('centre.dashboard')
                ->with('success', 'Bienvenue ' . $request->nom . '! Votre centre d\'état civil est maintenant enregistré et actif.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'enregistrement du centre d\'état civil', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Nettoyer si l'utilisateur a été créé mais le centre non
            if (isset($user)) {
                try {
                    $user->delete();
                } catch (\Exception $deleteError) {
                    Log::error('Erreur lors de la suppression de l\'utilisateur après erreur', [
                        'user_id' => $user->id,
                        'error' => $deleteError->getMessage(),
                    ]);
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de l\'enregistrement.',
                    'error' => config('app.debug') ? $e->getMessage() : 'Erreur serveur',
                ], 500);
            }

            return back()
                ->withInput($request->except('password', 'password_secondary'))
                ->with('error', 'Une erreur est survenue lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Déconnexion du centre d'état civil
     * POST /centre-etat-civil/logout
     */
    public function logout(Request $request)
    {
        try {
            $user = Auth::user();

            // Enregistrer l'activité
            if ($user) {
                LogActivity::create([
                    'user_id' => $user->id,
                    'action' => 'centre_logout',
                    'description' => 'Déconnexion du centre d\'état civil',
                    'ip_address' => $request->ip(),
                ]);

                Log::info('Déconnexion du centre d\'état civil', [
                    'user_id' => $user->id,
                ]);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Déconnexion réussie.',
                ]);
            }

            return redirect()
                ->route('home')
                ->with('success', 'Déconnexion réussie.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la déconnexion du centre d\'état civil', [
                'error' => $e->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la déconnexion.',
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue lors de la déconnexion.');
        }
    }

    /**
     * Recherche publique de centres (pour autocomplete)
     * GET /centre-etat-civil/api/search?q=...
     */
    public function searchCenters(Request $request)
    {
        $q = trim($request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $like = '%' . $q . '%';

        $centres = Centre::where('status', 'actif')
            ->where(function ($query) use ($like) {
                $query->where('center_code', 'like', $like)
                      ->orWhere('townhall_name', 'like', $like)
                      ->orWhere('nom', 'like', $like)
                      ->orWhere('office_name', 'like', $like);
            })
            ->select('id', 'center_code', 'townhall_name', 'nom', 'office_name')
            ->limit(25)
            ->get()
            ->map(function ($c) {
                $display = $c->townhall_name ?: $c->nom ?: $c->office_name ?: $c->center_code;
                return [
                    'id' => $c->id,
                    'code' => $c->center_code,
                    'name' => $display
                ];
            });

        return response()->json($centres);
    }

    /**
     * Valider les données du formulaire d'enregistrement
     */
    private function validateCenterData(Request $request)
    {
        $type = $request->type;

        // Champs communs
        $commonRules = [
            'code' => 'required|string|regex:/^[A-Z]{2}[0-9]{4}$/|unique:centres,center_code',
            'nom' => 'required|string|min:3|max:255',
            'type' => 'required|in:primary,secondary',
            'agent_role' => 'required_if:type,primary|in:officer,assistant,archivist,cashier,maire,director',
            'agent_role_secondary' => 'required_if:type,secondary|in:officer,assistant,archivist,cashier,maire,director',
        ];

        $messages = [
            'code.required' => 'Le code du centre est requis.',
            'code.regex' => 'Le code doit suivre le format: 2 lettres + 4 chiffres (ex: YD3001).',
            'code.unique' => 'Ce code de centre existe déjà.',
            'nom.required' => 'Le nom du centre est requis.',
            'nom.min' => 'Le nom doit contenir au moins 3 caractères.',
            'type.required' => 'Le type de centre est requis.',
            'type.in' => 'Type de centre invalide.',
            'agent_role.required_if' => 'Le rôle de l\'agent est requis pour un centre primaire.',
            'agent_role_secondary.required_if' => 'Le rôle de l\'agent est requis pour un centre secondaire.',
        ];

        // Règles supplémentaires selon le type
        if ($type === 'primary') {
            $commonRules = array_merge($commonRules, [
                'username' => 'required|string|min:3|max:50|regex:/^[A-Z0-9]+$/|unique:users,username',
                'password' => 'required|string|min:8|confirmed',
                'password_confirmation' => 'required',
                'townhall_name' => 'required|string|min:3|max:255',
                'municipality' => 'required|string|min:2|max:100',
                'approval_number' => 'required|string|min:3|max:50',
                'region' => 'required|string|min:2|max:100',
                'city' => 'required|string|min:2|max:100',
            ]);

            $messages = array_merge($messages, [
                'username.required' => 'Le nom d\'utilisateur est requis.',
                'username.regex' => 'Le nom d\'utilisateur doit être en majuscules sans espaces.',
                'username.unique' => 'Ce nom d\'utilisateur existe déjà.',
                'password.required' => 'Le mot de passe est requis.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.confirmed' => 'Les mots de passe ne correspondent pas.',
                'townhall_name.required' => 'Le nom de la mairie est requis.',
                'municipality.required' => 'La municipalité est requise.',
                'approval_number.required' => 'Le numéro d\'agrément est requis.',
                'region.required' => 'La région est requise.',
                'city.required' => 'La ville est requise.',
            ]);
        } else if ($type === 'secondary') {
            $commonRules = array_merge($commonRules, [
                'username_secondary' => 'required|string|min:3|max:50|regex:/^[A-Z0-9]+$/|unique:users,username',
                'password_secondary' => 'required|string|min:8|confirmed',
                'password_secondary_confirmation' => 'required',
                'office_name' => 'required|string|min:3|max:255',
                'primary_center_id' => 'required|exists:centres,id',
                'neighborhood' => 'required|string|min:2|max:100',
            ]);

            $messages = array_merge($messages, [
                'username_secondary.required' => 'Le nom d\'utilisateur est requis.',
                'username_secondary.regex' => 'Le nom d\'utilisateur doit être en majuscules sans espaces.',
                'username_secondary.unique' => 'Ce nom d\'utilisateur existe déjà.',
                'password_secondary.required' => 'Le mot de passe est requis.',
                'password_secondary.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password_secondary.confirmed' => 'Les mots de passe ne correspondent pas.',
                'office_name.required' => 'Le nom du bureau est requis.',
                'primary_center_id.required' => 'Veuillez sélectionner un centre primaire.',
                'primary_center_id.exists' => 'Le centre primaire sélectionné n\'existe pas.',
                'neighborhood.required' => 'Le quartier/localité est requis.',
            ]);
        }

        return Validator::make($request->all(), $commonRules, $messages);
    }

    /**
     * API: Charger les centres primaires (pour le dropdown des centres secondaires)
     * GET /api/centres-primaires
     */
    public function getPrimaryCentres()
    {
        try {
            $centres = Centre::where('center_type', 'primary')
                ->where('status', '!=', 'bloque')
                ->select('id', 'center_code', 'townhall_name', 'municipality', 'city')
                ->get()
                ->map(function ($centre) {
                    return [
                        'id' => $centre->id,
                        'label' => "{$centre->townhall_name} ({$centre->municipality}, {$centre->city})",
                        'code' => $centre->center_code,
                    ];
                });

            return response()->json($centres);
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des centres primaires', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des centres primaires.',
            ], 500);
        }
    }
}
