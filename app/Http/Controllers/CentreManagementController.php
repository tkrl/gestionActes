<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Models\LogActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Exception;

class CentreManagementController extends Controller
{
    /**
     * ============================================
     * AFFICHAGE DU FORMULAIRE D'AJOUT
     * ============================================
     */

    /**
     * Afficher le formulaire d'enregistrement d'un centre
     * GET /admin/centres/register
     */
    public function showRegisterForm()
    {
        // Vérifier que l'utilisateur est authentifié et a le rôle admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        // Récupérer tous les centres primaires pour le dropdown des centres secondaires
        $primaryCentres = Centre::where('center_type', 'primary')
            ->where('status', '!=', 'bloque')
            ->select('id', 'nom', 'center_code', 'townhall_name', 'municipality')
            ->get();

        return view('centers.register', compact('primaryCentres'));
    }

    /**
     * ============================================
     * CRÉATION/STOCKAGE
     * ============================================
     */

    /**
     * Stocker un nouveau centre en base de données
     * POST /admin/centres/register
     */
    public function store(Request $request)
    {
        // Vérifier l'authentification et l'autorisation
        if (!Auth::check()) {
            Log::warning('Tentative de store sans authentification');
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $user = Auth::user();
        if ($user->role !== 'admin') {
            Log::warning('Tentative de store avec rôle non-admin', [
                'user_id' => $user->id,
                'role' => $user->role
            ]);
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        // Valider les données du formulaire
        // Assainir certains champs: si envoyés comme tableaux (ex: par JS), convertir en string
        $sanitizeKeys = ['code','nom','type','townhall_name','municipality','city','commune','office_name','neighborhood','region','primary_center_id'];
        $input = $request->all();

        // Log avant sanitisation
        Log::info('Données brutes du formulaire', [
            'municipality' => ['value' => $input['municipality'] ?? null, 'type' => gettype($input['municipality'] ?? null)],
            'city' => ['value' => $input['city'] ?? null, 'type' => gettype($input['city'] ?? null)],
            'commune' => ['value' => $input['commune'] ?? null, 'type' => gettype($input['commune'] ?? null)],
        ]);

        foreach ($sanitizeKeys as $k) {
            if (isset($input[$k])) {
                // Si c'est un array, convertir en string
                if (is_array($input[$k])) {
                    $input[$k] = !empty($input[$k]) ? $input[$k][0] : '';
                }
                // Assurer que c'est une string (et pas null)
                if ($input[$k] === null) {
                    $input[$k] = '';
                } else {
                    $input[$k] = (string)$input[$k];
                }
            }
        }

        // Log après sanitisation
        Log::info('Données après sanitisation', [
            'municipality' => ['value' => $input['municipality'] ?? null, 'type' => gettype($input['municipality'] ?? null)],
            'city' => ['value' => $input['city'] ?? null, 'type' => gettype($input['city'] ?? null)],
            'commune' => ['value' => $input['commune'] ?? null, 'type' => gettype($input['commune'] ?? null)],
        ]);

        $request->merge($input);

        $validator = $this->validateCentreData($input);

        if ($validator->fails()) {
            Log::warning('Validation échouée lors de la création de centre', [
                'errors' => $validator->errors()->toArray(),
                'input_data' => array_diff_key($input, array_flip(['password']))
            ]);
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Veuillez corriger les erreurs du formulaire');
        }

        try {
            DB::beginTransaction();

            // Créer le centre et l'utilisateur associé via la méthode dédiée (passer les données sanitisées)
            $centre = $this->createCentre($input);

            DB::commit();

            // Déterminer le nom du centre
            $centreName = $centre->townhall_name ?? $centre->office_name;

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'creation_centre',
                'description' => "Nouveau centre créé: {$centreName} ({$centre->center_code})",
                'ip_address' => $request->ip(),
            ]);

                // Restez sur le formulaire après création pour permettre d'ajouter d'autres centres
                return back()->with('success', "Centre '{$centreName}' ajouté avec succès!");

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Erreur création centre: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request_data' => $request->except('password')
            ]);

            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du centre: ' . $e->getMessage());
        }
    }

    /**
     * ============================================
     * LECTURE/AFFICHAGE
     * ============================================
     */

    /**
     * Récupérer la liste de tous les centres
     * GET /admin/centres/list (API)
     */
    public function getCentres(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $query = Centre::query();

            // Filtrer par type si fourni
            if ($request->has('type') && in_array($request->type, ['primary', 'secondary'])) {
                $query->where('center_type', $request->type);
            }

            // Filtrer par statut si fourni
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filtrer par région si fourni
            if ($request->has('region')) {
                $query->where('region', $request->region);
            }

            // Recherche par nom ou code
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('townhall_name', 'like', "%{$search}%")
                      ->orWhere('center_code', 'like', "%{$search}%")
                      ->orWhere('office_name', 'like', "%{$search}%");
                });
            }

            // Pagination
            $perPage = $request->input('per_page', 15);
            $centres = $query->paginate($perPage);

            return response()->json($centres);
        } catch (Exception $e) {
            Log::error('Erreur récupération centres: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Récupérer les détails d'un centre
     * GET /admin/centres/{id} (API)
     */
    public function show($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $centre = Centre::findOrFail($id);

            // Inclure les centres secondaires si c'est un centre primaire
            if ($centre->center_type === 'primary') {
                $centre->load('secondaryCentres');
            } elseif ($centre->center_type === 'secondary') {
                // Inclure le centre primaire associé
                $centre->load('primaryCenter');
            }

            return response()->json($centre);
        } catch (Exception $e) {
            Log::error('Erreur récupération centre: ' . $e->getMessage());
            return response()->json(['error' => 'Centre non trouvé'], 404);
        }
    }

    /**
     * ============================================
     * MODIFICATION
     * ============================================
     */

    /**
     * Modifier un centre
     * PUT/PATCH /admin/centres/{id} (API)
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $centre = Centre::findOrFail($id);

            // Valider les données de modification
            $validator = $this->validateCentreUpdate($request, $id);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            // Sauvegarder les anciennes données
            $oldData = $centre->toArray();

            // Préparer les données à mettre à jour
            $updateData = [];

            // Champs communs
            if ($request->has('region')) $updateData['region'] = $request->region;
            if ($request->has('status')) $updateData['status'] = $request->status;

            // Champs spécifiques pour centre primaire
            if ($centre->center_type === 'primary') {
                if ($request->has('townhall_name')) $updateData['townhall_name'] = $request->townhall_name;
                if ($request->has('municipality')) $updateData['municipality'] = $request->municipality;
                if ($request->has('city')) $updateData['city'] = $request->city;
                if ($request->has('approval_number')) $updateData['approval_number'] = $request->approval_number;
            }

            // Champs spécifiques pour centre secondaire
            if ($centre->center_type === 'secondary') {
                if ($request->has('office_name')) $updateData['office_name'] = $request->office_name;
                if ($request->has('neighborhood')) $updateData['neighborhood'] = $request->neighborhood;
                if ($request->has('primary_center_id')) $updateData['primary_center_id'] = $request->primary_center_id;
            }

            // Modifier le mot de passe si fourni
            if ($request->has('password') && !empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            // Effectuer la mise à jour
            $centre->update($updateData);

            // Si on a mis à jour une municipalité ou une ville d'un centre primaire,
            // propager ces valeurs aux centres secondaires rattachés.
            if ($centre->center_type === 'primary' && (!empty($updateData['municipality']) || !empty($updateData['city']) || !empty($updateData['region']))) {
                try {
                    $propagate = [];
                    if (isset($updateData['municipality'])) $propagate['municipality'] = $updateData['municipality'];
                    if (isset($updateData['city'])) $propagate['city'] = $updateData['city'];
                    if (isset($updateData['region'])) $propagate['region'] = $updateData['region'];

                    if (!empty($propagate)) {
                        Centre::where('primary_center_id', $centre->id)->update($propagate);
                    }
                } catch (\Exception $e) {
                    Log::warning('Erreur propagation champs primaires vers secondaires', ['centre_id' => $centre->id, 'error' => $e->getMessage()]);
                }
            }

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'modification_centre',
                'description' => "Centre {$centre->center_code} modifié",
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Centre modifié avec succès',
                'data' => $centre
            ]);

        } catch (Exception $e) {
            Log::error('Erreur modification centre: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la modification'], 500);
        }
    }

    /**
     * ============================================
     * SUPPRESSION
     * ============================================
     */

    /**
     * Supprimer un centre
     * DELETE /admin/centres/{id} (API)
     */
    public function delete(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $centre = Centre::findOrFail($id);

            // Vérifications avant suppression
            if ($centre->center_type === 'primary' && $centre->secondaryCentres()->count() > 0) {
                return response()->json([
                    'error' => 'Impossible de supprimer ce centre primaire car il a des centres secondaires associés',
                    'secondary_count' => $centre->secondaryCentres()->count()
                ], 400);
            }

            $centreName = $centre->townhall_name ?? $centre->office_name;

            // Supprimer le centre
            $centre->delete();

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'suppression_centre',
                'description' => "Centre {$centre->center_code} supprimé ({$centreName})",
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Centre '{$centreName}' supprimé avec succès"
            ]);

        } catch (Exception $e) {
            Log::error('Erreur suppression centre: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la suppression'], 500);
        }
    }

    /**
     * ============================================
     * GESTION DES STATUTS
     * ============================================
     */

    /**
     * Changer le statut d'un centre (actif, inactif, bloque, maintenance)
     * POST /admin/centres/{id}/status (API)
     */
    public function changeStatus(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $request->validate([
            'status' => 'required|in:actif,inactif,maintenance,bloque',
            'reason' => 'nullable|string|max:255'
        ]);

        try {
            $centre = Centre::findOrFail($id);
            $oldStatus = $centre->status;

            $centre->update(['status' => $request->status]);

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'changement_statut_centre',
                'description' => "Statut du centre {$centre->center_code} changé de '{$oldStatus}' à '{$request->status}'",
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Statut du centre changé en '{$request->status}'"
            ]);

        } catch (Exception $e) {
            Log::error('Erreur changement statut: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du changement de statut'], 500);
        }
    }

    /**
     * ============================================
     * STATISTIQUES ET RAPPORTS
     * ============================================
     */

    /**
     * Récupérer les statistiques des centres
     * GET /admin/centres/stats (API)
     */
    public function getStats()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $stats = [
                'total_centres' => Centre::count(),
                'primary_centres' => Centre::where('center_type', 'primary')->count(),
                'secondary_centres' => Centre::where('center_type', 'secondary')->count(),
                'actif' => Centre::where('status', 'actif')->count(),
                'inactif' => Centre::where('status', 'inactif')->count(),
                'maintenance' => Centre::where('status', 'maintenance')->count(),
                'bloque' => Centre::where('status', 'bloque')->count(),
                'by_region' => Centre::select('region')
                    ->groupBy('region')
                    ->selectRaw('region, count(*) as count')
                    ->get(),
                'created_this_month' => Centre::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
            ];

            return response()->json($stats);
        } catch (Exception $e) {
            Log::error('Erreur récupération stats: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * ============================================
     * FONCTIONS PRIVÉES DE VALIDATION ET CRÉATION
     * ============================================
     */

    /**
     * Valider les données du formulaire d'enregistrement
     */
    private function validateCentreData($data)
    {
        // Accepter soit un Request soit un tableau
        if ($data instanceof Request) {
            $data = $data->all();
        }

        Log::info('Validation reçue avec type=' . ($data['type'] ?? 'ABSENT'));
        $baseRules = [
            'code' => 'required|string|max:20|unique:centres,center_code|regex:/^[A-Z]{2}[0-9]{4}$/',
            'nom' => 'required|string|max:255',
            'type' => 'required|in:primary,secondary',
            // region is required for primary centres; optional for secondary
            'region' => 'nullable|string|max:100',
            // username/password not provided on the form; optional if present
            'username' => ['nullable','string','max:100', Rule::unique('users','username'), Rule::unique('centres','username')],
            'password' => 'nullable|string|min:8|confirmed',
            // agent role: optional, we will default to 'director' when absent
            'agent_role' => 'nullable|string|max:50',
        ];

        $primaryRules = [
            'townhall_name' => 'nullable|string|max:255',
            'municipality' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'commune' => 'nullable|string|max:100',
        ];

        $secondaryRules = [
            'office_name' => 'nullable|string|max:255',
            // Accept array or string from the form; we sanitize arrays to strings earlier
            'neighborhood' => 'nullable|string|max:255',
            'primary_center_id' => 'nullable|integer|exists:centres,id',
        ];

        // Si c'est un centre secondaire, rendre les champs requis
        if (isset($data['type']) && $data['type'] === 'secondary') {
            $secondaryRules['neighborhood'] = 'required|string|max:255';
            $secondaryRules['primary_center_id'] = 'required|integer|exists:centres,id';
        }

        // Si c'est un centre primaire, rendre les champs primaires requis
        if (isset($data['type']) && $data['type'] === 'primary') {
            $primaryRules['municipality'] = 'required|string|max:100';
            $primaryRules['city'] = 'required|string|max:100';
            $primaryRules['commune'] = 'required|string|max:100';
        }

        $rules = array_merge($baseRules, $primaryRules, $secondaryRules);

        return Validator::make($data, $rules, [
            'code.regex' => 'Le code doit être au format: 2 lettres + 4 chiffres (ex: YD3001)',
            'code.unique' => 'Ce code de centre existe déjà',
            'username.unique' => 'Ce nom d\'utilisateur existe déjà',
            'password.min' => 'Le mot de passe doit contenir au minimum 8 caractères',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas',
            'townhall_name.required_if' => 'Le nom de la mairie est requis pour un centre primaire',
            'municipality.required_if' => 'La municipalité est requise pour un centre primaire',
            'city.required_if' => 'La ville est requise pour un centre primaire',
            'commune.required_if' => 'La commune est requise pour un centre primaire',
            'office_name.required_if' => 'Le nom du bureau est requis pour un centre secondaire',
            'neighborhood.required_if' => 'Le quartier est requis pour un centre secondaire',
            'primary_center_id.required_if' => 'Le centre primaire rattaché est requis pour un centre secondaire',
            'primary_center_id.exists' => 'Le centre primaire sélectionné n\'existe pas',
        ]);
    }

    /**
     * Valider les données de modification
     */
    private function validateCentreUpdate(Request $request, $id)
    {
        $centre = Centre::findOrFail($id);

        $baseRules = [
            'region' => 'sometimes|string|max:100',
            'status' => 'sometimes|in:actif,inactif,maintenance,bloque',
            'password' => 'nullable|string|min:8',
        ];

        $primaryRules = [];
        $secondaryRules = [];

        if ($centre->center_type === 'primary') {
            $primaryRules = [
                'townhall_name' => 'sometimes|string|max:255',
                'municipality' => 'sometimes|string|max:100',
                'city' => 'sometimes|string|max:100',
                'approval_number' => 'nullable|string|max:50',
            ];
        } else {
            $secondaryRules = [
                'office_name' => 'sometimes|string|max:255',
                'primary_center_id' => 'sometimes|exists:centres,id',
                'neighborhood' => 'sometimes|string|max:255',
            ];
        }

        $rules = array_merge($baseRules, $primaryRules, $secondaryRules);

        return Validator::make($request->all(), $rules);
    }

    /**
     * Créer un nouveau centre
     */
    private function createCentre($data)
    {
        // Accepter soit un Request soit un array
        if ($data instanceof Request) {
            $data = $data->all();
        }

        // Déterminer username / email à partir du formulaire (fallback sur le code).
        // Ne pas autoriser l'admin à définir le mot de passe: le centre le définira au premier accès.
        $code = strtoupper($data['code'] ?? '');
        $usernamePlain = $data['username'] ?? $code;
        $username = strtoupper($usernamePlain);
        $email = $data['email'] ?? 'centre.' . strtolower($code) . '@monacte.cm';
        $agentRole = $data['agent_role'] ?? 'director';

        // Créer l'utilisateur associé au centre sans mot de passe utilisable.
        // On génère un random password and mark password_needs_reset = true so centre must set it on first login.
        $random = bin2hex(random_bytes(16));
        $hashed = Hash::make($random);

        $user = User::create([
              'prenom' => 'Centre',
              'nom' => $data['nom'] ?? $code,
              'email' => $email,
              'phone' => $data['phone'] ?? '600000000',
              'password' => $hashed,
              'role' => 'officier',
              'is_blocked' => false,
              'email_verified_at' => now(),
              'password_needs_reset' => true,
        ]);

        $centreData = [
            'center_code' => $code,
            'center_type' => $data['type'] ?? 'primary',
            'username' => $username,
            // Do not store an admin-set password — centres set their own password at first-login
            'password' => null,
            'agent_role' => $agentRole,
            'region' => $data['region'] ?? null,
            'departement' => $data['departement'] ?? null,
            'status' => 'actif',
            'user_id' => $user->id,
        ];

        // Utiliser le champ 'nom' comme nom principal du centre si les champs spécifiques sont vides
        if (($data['type'] ?? 'primary') === 'primary') {
            $centreData['townhall_name'] = $data['townhall_name'] ?? $data['nom'] ?? '';
            $centreData['municipality'] = $data['municipality'] ?? null;
            $centreData['city'] = $data['city'] ?? null;
            $centreData['commune'] = $data['commune'] ?? null;
        } else {
            $centreData['office_name'] = $data['office_name'] ?? $data['nom'] ?? '';
            $centreData['neighborhood'] = $data['neighborhood'] ?? null;
            $centreData['primary_center_id'] = $data['primary_center_id'] ?? null;
            // Si un centre primaire est fourni, hériter de la municipalité et de la ville
            if (!empty($centreData['primary_center_id'])) {
                try {
                    $primary = Centre::find($centreData['primary_center_id']);
                    if ($primary) {
                        $centreData['municipality'] = $primary->municipality;
                        $centreData['city'] = $primary->city;
                        // Optionnel: hériter également de la région
                        $centreData['region'] = $primary->region ?? $centreData['region'];
                    }
                } catch (\Exception $e) {
                    Log::warning('Impossible de charger le centre primaire pour héritage', ['primary_id' => $centreData['primary_center_id'], 'error' => $e->getMessage()]);
                }
            }
        }

        return Centre::create($centreData);
    }

    /**
     * ============================================
     * RÉCUPÉRATION DES PRIMAIRES (pour dropdown)
     * ============================================
     */

    /**
     * Récupérer les centres primaires (pour dropdown des secondaires)
     * GET /admin/centres/primary-list (API)
     */
    public function getPrimaryCentres()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $primaryCentres = Centre::where('center_type', 'primary')
                ->where('status', '!=', 'bloque')
                ->select('id', 'center_code', 'townhall_name', 'municipality')
                ->get();

            return response()->json($primaryCentres);
        } catch (Exception $e) {
            Log::error('Erreur récupération centres primaires: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Vérifier la disponibilité du code
     * POST /admin/centres/check-code (API)
     */
    public function checkCodeAvailability(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        try {
            $exists = Centre::where('center_code', $request->code)->exists();

            return response()->json([
                'available' => !$exists,
                'code' => $request->code
            ]);
        } catch (Exception $e) {
            Log::error('Erreur vérification code: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    /**
     * Vérifier la disponibilité du username
     * POST /admin/centres/check-username (API)
     */
    public function checkUsernameAvailability(Request $request)
    {
        $request->validate(['username' => 'required|string']);

        try {
            $existsInCentres = Centre::where('username', $request->username)->exists();
            $existsInUsers = User::where('username', $request->username)->exists();
            $exists = $existsInCentres || $existsInUsers;

            return response()->json([
                'available' => !$exists,
                'username' => $request->username
            ]);
        } catch (Exception $e) {
            Log::error('Erreur vérification username: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }
}
