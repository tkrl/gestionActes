<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Centre;
use App\Models\Acte;
use App\Models\LogActivity;
use App\Models\SecurityAlert;
use App\Models\Demande;
use App\Models\CentreSante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Exception;

class AdminController extends Controller
{
    // Dashboard admin (protégé)
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        // Récupérer les informations de l'admin connecté
        $adminUser = Auth::user();

        // Récupérer les statistiques et données
        $stats = $this->getDashboardStats();
        $recentDemands = $this->getRecentDemands();
        $recentActes = $this->getRecentActes();
        $recentActivities = $this->getRecentActivities();
        $securityAlertsCount = SecurityAlert::whereNull('resolved_at')->count();

        // Récupérer les utilisateurs organisés par catégorie
        $citoyens = User::where('role', 'citoyen')->get(['id', 'prenom', 'nom', 'email', 'phone', 'is_blocked', 'created_at', 'updated_at'])->map(function($user) {
            return $this->formatUserData($user, 'citoyen');
        });

        $hospitaux = CentreSante::all(['id', 'nom', 'email', 'telephone', 'region', 'ville', 'status', 'created_at', 'updated_at'])->map(function($center) {
            return [
                'id' => $center->id,
                'nom_complet' => $center->nom,
                'email' => $center->email,
                'phone' => $center->telephone,
                'role' => 'centre_hospitalier',
                'statut' => $center->status === 'bloque' ? 'Bloqué' : 'Actif',
                'is_blocked' => $center->status === 'bloque',
                'date_creation' => $center->created_at->format('d/m/Y H:i'),
                'derniere_connexion' => $center->updated_at ? $center->updated_at->format('d/m/Y H:i') : 'Jamais',
            ];
        });

        $centresEtatCivil = Centre::all(['id', 'center_code', 'nom', 'townhall_name', 'region', 'city', 'status', 'user_id', 'created_at', 'updated_at'])->map(function($center) {
            $user = User::find($center->user_id);
            return [
                'id' => $center->id,
                'code' => $center->center_code,
                'nom_complet' => $center->nom ?? $center->townhall_name ?? 'N/A',
                'email' => $user ? $user->email : 'N/A',
                'phone' => $user ? $user->phone : 'N/A',
                'region' => $center->region ?? 'N/A',
                'role' => 'centre_etat_civil',
                'statut' => $center->status === 'bloque' ? 'Bloqué' : ($center->status === 'actif' ? 'Actif' : 'Inactif'),
                'is_blocked' => $center->status === 'bloque',
                'date_creation' => $center->created_at->format('d/m/Y H:i'),
                'derniere_connexion' => $center->updated_at ? $center->updated_at->format('d/m/Y H:i') : 'Jamais',
            ];
        });

        // Total utilisateurs par catégorie
        $userStats = [
            'citoyens' => $citoyens->count(),
            'hospitaux' => $hospitaux->count(),
            'centres' => $centresEtatCivil->count(),
            'total' => $citoyens->count() + $hospitaux->count() + $centresEtatCivil->count(),
        ];

        // Passer les données à la vue
        return view('dashboard.dashboard-admin', [
            'adminUser' => $adminUser,
            'citoyens' => $citoyens,
            'hospitaux' => $hospitaux,
            'centresEtatCivil' => $centresEtatCivil,
            'userStats' => $userStats,
            'stats' => $stats,
            'recentDemands' => $recentDemands,
            'recentActes' => $recentActes,
            'recentActivities' => $recentActivities,
            'securityAlertsCount' => $securityAlertsCount,
            'totalDemands' => $stats['totalDemands'] ?? 0,
            'totalActes' => $stats['totalActes'] ?? 0,
            'activeCenters' => $stats['activeCenters'] ?? 0,            'digitizedActs' => $stats['scannedDocuments'] ?? 0,
            'scannedDocuments' => $stats['scannedDocuments'] ?? 0,
            'totalUsers' => $stats['totalUsers'] ?? 0,
            'securityAlerts' => $stats['securityAlerts'] ?? 0,
            'citizensCount' => $stats['citizensCount'] ?? 0,
            'hospitalsCount' => $stats['hospitalsCount'] ?? 0,
            'centersCount' => $stats['centersCount'] ?? 0,
            'centersTrend' => $stats['centersTrend'] ?? 0,
            'scansTrend' => $stats['scansTrend'] ?? 0,
        ]);
    }

    /**
     * Formater les données utilisateur
     */
    private function formatUserData($user, $role)
    {
        return [
            'id' => $user->id,
            'nom_complet' => trim($user->prenom . ' ' . $user->nom),
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $role,
            'statut' => $user->is_blocked ? 'Bloqué' : 'Actif',
            'is_blocked' => $user->is_blocked,
            'date_creation' => $user->created_at->format('d/m/Y H:i'),
            'derniere_connexion' => $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Jamais',
        ];
    }

     public function showAddCenter()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        return view('centers.register'); // Create this view later
    }
    public function showArchives()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        return view('admin-archives'); // Use correct view name
    }

    // Récupérer les statistiques du dashboard
    private function getDashboardStats()
    {
        try {
            return [
                'activeCenters' => Centre::where('status', 'actif')->count(),
                'scannedDocuments' => Acte::whereNotNull('fichier_num')->count(),
                'totalUsers' => User::where('role', '!=', 'admin')->count(),
                'securityAlerts' => SecurityAlert::whereNull('resolved_at')->count(),
                'centersTrend' => $this->getMonthlyTrend(Centre::class),
                'scansTrend' => $this->getMonthlyTrend(Acte::class, 'fichier_num'),
                'citizensCount' => User::where('role', 'citoyen')->count(),
                'hospitalsCount' => CentreSante::count(),
                'centersCount' => Centre::count(),
                'totalDemands' => Demande::count(),
                'totalActes' => Acte::count(),
            ];
        } catch (Exception $e) {
            Log::error('Erreur récupération stats dashboard: ' . $e->getMessage());
            return [];
        }
    }

    // Calculer la tendance mensuelle
    private function getMonthlyTrend($model, $field = null)
    {
        $currentMonth = Carbon::now()->month;
        $lastMonth = Carbon::now()->subMonth()->month;

        if ($field) {
            $currentCount = $model::whereMonth('created_at', $currentMonth)
                                ->whereNotNull($field)
                                ->count();
            $lastCount = $model::whereMonth('created_at', $lastMonth)
                              ->whereNotNull($field)
                              ->count();
        } else {
            $currentCount = $model::whereMonth('created_at', $currentMonth)->count();
            $lastCount = $model::whereMonth('created_at', $lastMonth)->count();
        }

        if ($lastCount == 0) {
            return $currentCount > 0 ? 100 : 0;
        }

        return round((($currentCount - $lastCount) / $lastCount) * 100, 2);
    }

    // Récupérer les activités récentes
    private function getRecentActivities()
    {
        return LogActivity::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($activity) {
                $activity->action_icon = $this->getActionIcon($activity->action);
                $activity->action_color = $this->getActionColor($activity->action);
                return $activity;
            });
    }

    private function getActionIcon($action)
    {
        $icons = [
            'connexion_admin' => 'login',
            'deconnexion_admin' => 'logout',
            'tentative_connexion_echouee' => 'block',
            'blocage_utilisateur' => 'block',
            'modification_centre' => 'edit',
            'creation_centre' => 'add',
            'validation_acte' => 'check_circle'
        ];

        return $icons[$action] ?? 'info';
    }

    private function getActionColor($action)
    {
        $colors = [
            'connexion_admin' => 'success',
            'deconnexion_admin' => 'secondary',
            'tentative_connexion_echouee' => 'danger',
            'blocage_utilisateur' => 'danger',
            'modification_centre' => 'primary',
            'creation_centre' => 'success',
            'validation_acte' => 'success'
        ];

        return $colors[$action] ?? 'info';
    }

    // Récupérer les demandes récentes
    private function getRecentDemands()
    {
        return Demande::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($demand) {
                $demand->type_color = $this->getDemandTypeColor($demand->type);
                $demand->status_color = $this->getDemandStatusColor($demand->status);
                $demand->user_name = $demand->user->full_name ?? 'Utilisateur inconnu';
                return $demand;
            });
    }

    private function getDemandTypeColor($type)
    {
        $colors = [
            'naissance' => 'primary',
            'mariage' => 'success',
            'deces' => 'secondary'
        ];

        return $colors[$type] ?? 'info';
    }

    private function getDemandStatusColor($status)
    {
        $colors = [
            'en_attente' => 'warning',
            'en_cours' => 'info',
            'valide' => 'success',
            'rejete' => 'danger'
        ];

        return $colors[$status] ?? 'secondary';
    }

    // Récupérer les actes récents
    private function getRecentActes()
    {
        return Acte::with(['centre', 'user'])
            ->whereNotNull('fichier_num')
            ->latest()
            ->take(5)
            ->get();
    }

    // Récupérer la distribution par région
    private function getRegionDistribution()
    {
        return Centre::select('region', DB::raw('count(*) as count'))
            ->groupBy('region')
            ->orderByDesc('count')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $total = Centre::count();
                $item->percentage = $total > 0 ? round(($item->count / $total) * 100) : 0;
                return $item;
            });
    }

    // ============================================
    // API Endpoints
    // ============================================

    // API: Récupérer les statistiques
    public function getStats()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $stats = $this->getDashboardStats();
        return response()->json($stats);
    }

    // API: Récupérer les utilisateurs par catégorie
    public function getUsersByCategory($category)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            switch ($category) {
                case 'citoyens':
                    $users = User::where('role', 'citoyen')
                        ->select('id', 'prenom', 'nom', 'email', 'phone', 'is_blocked', 'created_at')
                        ->latest()
                        ->get()
                        ->map(function($u) {
                            return [
                                'id' => $u->id,
                                'name' => trim($u->prenom . ' ' . $u->nom),
                                'email' => $u->email,
                                'phone' => $u->phone,
                                'status' => $u->is_blocked ? 'bloque' : 'actif',
                                'is_blocked' => (bool) $u->is_blocked,
                                'created_at' => $u->created_at,
                            ];
                        });
                    break;

                case 'hospitals':
                    $users = CentreSante::with('responsable')
                        ->select('id', 'nom', 'email', 'telephone', 'region', 'ville', 'status', 'created_at')
                        ->latest()
                        ->get()
                        ->map(function($c) {
                            return [
                                'id' => $c->id,
                                'name' => $c->nom,
                                'nom' => $c->nom,
                                'email' => $c->email,
                                'phone' => $c->telephone,
                                'telephone' => $c->telephone,
                                'region' => $c->region,
                                'ville' => $c->ville,
                                'status' => $c->status,
                                'created_at' => $c->created_at,
                            ];
                        });
                    break;

                case 'centers':
                    $users = Centre::select('id', 'center_code as code', 'nom', 'region', 'city as ville', 'municipality as commune', 'email', 'telephone', 'status', 'created_at')
                        ->latest()
                        ->get()
                        ->map(function($c) {
                            return [
                                'id' => $c->id,
                                'code' => $c->code,
                                'name' => $c->nom,
                                'nom' => $c->nom,
                                'region' => $c->region,
                                'ville' => $c->ville,
                                'commune' => $c->commune ?? $c->municipality,
                                'email' => $c->email ?? null,
                                'phone' => $c->telephone ?? null,
                                'telephone' => $c->telephone ?? null,
                                'status' => $c->status ?? null,
                                'created_at' => $c->created_at,
                            ];
                        });
                    break;

                default:
                    return response()->json(['error' => 'Catégorie invalide'], 400);
            }

            return response()->json($users);
        } catch (Exception $e) {
            Log::error('Erreur récupération utilisateurs par catégorie: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    // API: Récupérer les centres
    public function getCenters(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            $query = Centre::query();

            if ($request->has('center_id')) {
                $query->where('id', $request->center_id);
            }

            $centers = $query->get();
            return response()->json($centers);
        } catch (Exception $e) {
            Log::error('Erreur récupération centres: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    // API: Bloquer un utilisateur/centre
    public function block($type, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            if ($type === 'user') {
                $user = User::findOrFail($id);
                $user->update(['is_blocked' => true]);

                LogActivity::create([
                    'user_id' => Auth::id(),
                    'action' => 'blocage_utilisateur',
                    'description' => "Utilisateur {$user->email} bloqué",
                    'ip_address' => request()->ip(),
                ]);
            } elseif ($type === 'center') {
                $centre = Centre::findOrFail($id);
                $centre->update(['status' => 'bloque']);

                // Bloquer aussi les utilisateurs associés
                User::where('centre_id', $id)->update(['is_blocked' => true]);

                LogActivity::create([
                    'user_id' => Auth::id(),
                    'action' => 'blocage_centre',
                    'description' => "Centre {$centre->nom} bloqué",
                    'ip_address' => request()->ip(),
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Blocage réussi']);
        } catch (Exception $e) {
            Log::error('Erreur blocage: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du blocage'], 500);
        }
    }

    // API: Débloquer un utilisateur/centre
    public function unblock($type, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        try {
            // Support several type identifiers used by the frontend
            if (in_array($type, ['user', 'citoyens'])) {
                $user = User::findOrFail($id);
                $user->update(['is_blocked' => false]);
            } elseif (in_array($type, ['center', 'centers'])) {
                $centre = Centre::findOrFail($id);
                $centre->update(['status' => 'actif']);

                // Débloquer aussi les utilisateurs associés (is_blocked flag)
                User::where('centre_id', $id)->update(['is_blocked' => false]);
            } elseif (in_array($type, ['hospital', 'hospitals'])) {
                $hospital = CentreSante::findOrFail($id);
                $hospital->update(['status' => 'actif']);

                // If hospitals have related users, try to unblock them as well
                User::where('centre_sante_id', $id)->update(['is_blocked' => false]);
            }

            return response()->json(['success' => true, 'message' => 'Déblocage réussi']);
        } catch (Exception $e) {
            Log::error('Erreur déblocage: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du déblocage'], 500);
        }
    }

    // API: Bloquer un utilisateur avec raison
    public function blockUser(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $request->validate([
            'user_id' => 'required',
            'category' => 'required|in:citoyens,hospitals,centers',
            'reason' => 'required|string|max:255',
        ]);

        try {
            if ($request->category === 'citoyens') {
                $user = User::findOrFail($request->user_id);
                $user->update(['is_blocked' => true]);

                $description = "Citoyen {$user->email} bloqué";
            } elseif ($request->category === 'hospitals') {
                $hospital = CentreSante::findOrFail($request->user_id);
                $hospital->update(['status' => 'bloque']);

                $description = "Centre hospitalier {$hospital->nom} bloqué";
            } elseif ($request->category === 'centers') {
                $centre = Centre::findOrFail($request->user_id);
                $centre->update(['status' => 'bloque']);

                $description = "Centre d'état civil {$centre->nom} bloqué";
            }

            // Créer une alerte de sécurité
            SecurityAlert::create([
                'user_id' => Auth::id(),
                'type' => 'blocage_manuel',
                'description' => "{$description}. Raison: {$request->reason}",
                'severity' => 'high',
                'resolved' => false,
            ]);

            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'blocage_utilisateur_manuel',
                'description' => $description,
                'ip_address' => $request->ip(),
            ]);

            return response()->json(['success' => true, 'message' => 'Utilisateur bloqué avec succès']);
        } catch (Exception $e) {
            Log::error('Erreur blocage utilisateur: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du blocage'], 500);
        }
    }

    // API: Modifier un centre
    public function modifyCenter(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $request->validate([
            'centre_id' => 'required|exists:centres,id',
            'nom' => 'required|string|max:255',
            'region' => 'required|string|max:100',
            'ville' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
            'status' => 'required|in:actif,inactif,maintenance,bloque',
            'agrement_number' => 'nullable|string|max:50',
        ]);

        try {
            $centre = Centre::findOrFail($request->centre_id);
            $oldData = $centre->toArray();

            $centre->update($request->only([
                'nom', 'region', 'ville', 'email', 'telephone',
                'adresse', 'status', 'agrement_number'
            ]));

            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'modification_centre',
                'description' => "Centre {$centre->nom} modifié",
                'details' => json_encode([
                    'old' => $oldData,
                    'new' => $centre->toArray()
                ]),
                'ip_address' => $request->ip(),
            ]);

            return response()->json(['success' => true, 'message' => 'Centre modifié avec succès']);
        } catch (Exception $e) {
            Log::error('Erreur modification centre: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de la modification'], 500);
        }
    }

    // ============================================
    // Archives Page
    // ============================================

    public function archives()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $archives = Acte::with(['centre', 'user'])
            ->whereNotNull('fichier_num')
            ->latest()
            ->paginate(20);

        return view('admin.archives', compact('archives'));
    }

    // ============================================
    // Demands Page
    // ============================================

    public function demands()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $demands = Demande::with('user')
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Demande::count(),
            'en_attente' => Demande::where('status', 'en_attente')->count(),
            'en_cours' => Demande::where('status', 'en_cours')->count(),
            'valide' => Demande::where('status', 'valide')->count(),
            'rejete' => Demande::where('status', 'rejete')->count(),
        ];

        return view('admin.demands', compact('demands', 'stats'));
    }

    public function showDemande(Demande $demande)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $demande->load(['user', 'centre', 'acte']);

        return view('admin.demande-detail', compact('demande'));
    }

    public function acceptDemande(Demande $demande)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        if ($demande->status !== 'en_attente') {
            return redirect()->back()->with('error', 'Cette demande ne peut pas être acceptée.');
        }

        $demande->update(['status' => 'en_cours']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'demande_acceptee',
            'description' => 'Demande #' . $demande->id . ' acceptée',
        ]);

        return redirect()->back()->with('success', 'Demande acceptée avec succès.');
    }

    public function rejectDemande(Demande $demande)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        if ($demande->status !== 'en_attente') {
            return redirect()->back()->with('error', 'Cette demande ne peut pas être rejetée.');
        }

        $demande->update(['status' => 'rejete']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'demande_rejetee',
            'description' => 'Demande #' . $demande->id . ' rejetée',
        ]);

        return redirect()->back()->with('success', 'Demande rejetée.');
    }

    // ============================================
    // Security Page
    // ============================================

    public function security()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $alerts = SecurityAlert::with('user')
            ->latest()
            ->paginate(20);

        $blockedUsers = User::where('is_blocked', true)->count();
        $blockedCenters = Centre::where('status', 'bloque')->count();
        $failedLogins = LogActivity::where('action', 'tentative_connexion_echouee')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        return view('admin.security', compact('alerts', 'blockedUsers', 'blockedCenters', 'failedLogins'));
    }

    // ============================================
    // Add Center Form
    // ============================================

    public function showRegisterCentreForm()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        return view('centers.register');
    }

    public function storeCentre(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $request->validate([
            'code' => 'required|string|max:20|unique:centres,code',
            'nom' => 'required|string|max:255',
            'type' => 'required|in:primary,secondary',
            'region' => 'required|string|max:100',
            'ville' => 'required|string|max:100',
            'adresse' => 'required|string|max:500',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:centres,email',
            'responsable' => 'required|string|max:255',
            'agrement_number' => 'nullable|string|max:50',
        ]);

        try {
            $centre = Centre::create([
                'code' => $request->code,
                'nom' => $request->nom,
                'type' => $request->type,
                'region' => $request->region,
                'ville' => $request->ville,
                'adresse' => $request->adresse,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'responsable' => $request->responsable,
                'agrement_number' => $request->agrement_number,
                'status' => 'actif',
                'date_creation' => now(),
            ]);

            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'creation_centre',
                'description' => "Nouveau centre créé: {$centre->nom}",
                'ip_address' => $request->ip(),
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Centre créé avec succès');
        } catch (Exception $e) {
            Log::error('Erreur création centre: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la création du centre');
        }
    }

    // ============================================
    // Logs Page
    // ============================================

    public function logs()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        $logs = LogActivity::with('user')
            ->latest()
            ->paginate(50);

        return view('admin.logs', compact('logs'));
    }

    // ============================================
    // Déconnexion
    // ============================================

    public function logout(Request $request)
    {
        if (Auth::check()) {
            LogActivity::create([
                'user_id' => Auth::id(),
                'action' => 'deconnexion_admin',
                'description' => 'Déconnexion admin',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin-login')->with('success', 'Déconnexion réussie.');
    }

    // ============================================
    // Admin Management Pages
    // ============================================

    public function archivesPage()
    {
        $archives = LogActivity::latest()->paginate(20);
        $userArchives = User::where('is_deleted', true)->paginate(20);
        return view('admin.archives', compact('archives', 'userArchives'));
    }

    public function centersPage()
    {
        $centers = Centre::all();
        return view('admin.centers', compact('centers'));
    }

    public function editCenterPage($id)
    {
        $center = Centre::find($id);
        if (!$center) {
            return redirect()->back()->with('error', 'Centre non trouvé');
        }
        return view('admin.centers.edit', compact('center'));
    }

    public function centresByRegion()
    {
        // Récupérer tous les centres groupés par région
        $centres = Centre::all()
            ->groupBy('region')
            ->sortKeys();

        // Formater les données pour la vue
        $centresByRegion = [];
        $regions = ['Adamaoua', 'Centre', 'Est', 'Extrême-Nord', 'Littoral', 'Nord', 'Nord-Ouest', 'Ouest', 'Sud', 'Sud-Ouest'];

        foreach ($regions as $region) {
            $centresInRegion = Centre::where('region', $region)->get(['id', 'center_code', 'nom', 'center_type', 'townhall_name', 'office_name', 'region', 'status', 'user_id', 'created_at', 'updated_at'])->map(function($center) {
                $user = User::find($center->user_id);
                return [
                    'id' => $center->id,
                    'code' => $center->center_code,
                    'nom' => $center->nom ?? ($center->center_type === 'primary' ? $center->townhall_name : $center->office_name) ?? 'N/A',
                    'type' => $center->center_type,
                    'type_label' => $center->center_type === 'primary' ? 'Centre Primaire' : 'Centre Secondaire',
                    'email' => $user ? $user->email : 'N/A',
                    'phone' => $user ? $user->phone : 'N/A',
                    'region' => $center->region,
                    'statut' => $center->status === 'bloque' ? 'Bloqué' : ($center->status === 'actif' ? 'Actif' : 'Inactif'),
                    'is_blocked' => $center->status === 'bloque',
                    'date_creation' => $center->created_at->format('d/m/Y H:i'),
                ];
            });

            if ($centresInRegion->count() > 0) {
                $centresByRegion[$region] = $centresInRegion;
            }
        }

        $totalCentres = Centre::count();
        $totalPrimaires = Centre::where('center_type', 'primary')->count();
        $totalSecondaires = Centre::where('center_type', 'secondary')->count();

        return view('admin.centres-by-region', compact('centresByRegion', 'totalCentres', 'totalPrimaires', 'totalSecondaires'));
    }

    public function centresHierarchy()
    {
        // Récupérer tous les centres primaires avec leurs secondaires
        $centresPrimaires = Centre::where('center_type', 'primary')
            ->with(['user', 'secondaryCenters.user'])
            ->get()
            ->map(function($centre) {
                return [
                    'id' => $centre->id,
                    'code' => $centre->center_code,
                    'nom' => $centre->nom ?? $centre->townhall_name ?? 'N/A',
                    'type' => 'primary',
                    'type_label' => 'Centre Primaire',
                    'municipality' => $centre->municipality ?? 'N/A',
                    'region' => $centre->region ?? 'N/A',
                    'email' => $centre->user ? $centre->user->email : 'N/A',
                    'phone' => $centre->user ? $centre->user->phone : 'N/A',
                    'statut' => $centre->status === 'bloque' ? 'Bloqué' : ($centre->status === 'actif' ? 'Actif' : 'Inactif'),
                    'is_blocked' => $centre->status === 'bloque',
                    'date_creation' => $centre->created_at->format('d/m/Y H:i'),
                    'secondaires' => $centre->secondaryCenters ? $centre->secondaryCenters->map(function($sec) use ($centre) {
                        return [
                            'id' => $sec->id,
                            'code' => $sec->center_code,
                            'nom' => $sec->nom ?? $sec->office_name ?? 'N/A',
                            'type' => 'secondary',
                            'type_label' => 'Centre Secondaire',
                            'office_name' => $sec->office_name ?? 'N/A',
                            'neighborhood' => $sec->neighborhood ?? 'N/A',
                            'municipality' => $centre->municipality ?? 'N/A', // Hérite de la municipalité du primaire
                            'region' => $sec->region ?? $centre->region ?? 'N/A',
                            'email' => $sec->user ? $sec->user->email : 'N/A',
                            'phone' => $sec->user ? $sec->user->phone : 'N/A',
                            'statut' => $sec->status === 'bloque' ? 'Bloqué' : ($sec->status === 'actif' ? 'Actif' : 'Inactif'),
                            'is_blocked' => $sec->status === 'bloque',
                            'date_creation' => $sec->created_at->format('d/m/Y H:i'),
                        ];
                    })->toArray() : []
                ];
            });

        $totalCentres = Centre::count();
        $totalPrimaires = Centre::where('center_type', 'primary')->count();
        $totalSecondaires = Centre::where('center_type', 'secondary')->count();

        return view('admin.centres-hierarchy', compact('centresPrimaires', 'totalCentres', 'totalPrimaires', 'totalSecondaires'));
    }

    public function healthCentersPage()
    {
        $centers = CentreSante::all();
        return view('admin.health-centers', compact('centers'));
    }

    public function usersPage()
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }

    public function demandsPage()
    {
        $demands = Demande::paginate(20);
        return view('admin.demands', compact('demands'));
    }

    public function securityPage()
    {
        $alerts = SecurityAlert::latest()->paginate(20);
        return view('admin.security', compact('alerts'));
    }

    public function logsPage()
    {
        $logs = LogActivity::with('user')->latest()->paginate(50);
        return view('admin.logs', compact('logs'));
    }

    public function generatePDF()
    {
        // Generate a simple PDF report
        $stats = $this->getDashboardStats();
        return response()->json(['message' => 'PDF generation would happen here'], 200);
    }

    // ============================================
    // Dashboard Stats API
    // ============================================

    public function dashboardStats()
    {
        return response()->json($this->getDashboardStats());
    }

    // ============================================
    // Centers API
    // ============================================

    public function getCenter($id)
    {
        $center = Centre::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Centre not found'], 404);
        }
        return response()->json(['success' => true, 'center' => [
            'id' => $center->id,
            'nom' => $center->nom,
            'region' => $center->region,
            'email' => $center->email,
            'tel' => $center->telephone
        ]]);
    }

    public function updateCenter(Request $request, $id)
    {
        $center = Centre::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Centre not found'], 404);
        }

        $center->update($request->only(['nom', 'region', 'email', 'telephone']));

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'update_centre',
            'description' => "Centre {$center->nom} modifié",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Centre updated successfully']);
    }

    public function blockCenter(Request $request, $id)
    {
        $center = Centre::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Centre not found'], 404);
        }

        $center->update(['status' => 'blocked']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'block_centre',
            'description' => "Centre {$center->nom} bloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Centre blocked successfully']);
    }

    public function unblockCenter(Request $request, $id)
    {
        $center = Centre::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Centre not found'], 404);
        }

        $center->update(['status' => 'active']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'unblock_centre',
            'description' => "Centre {$center->nom} débloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Centre unblocked successfully']);
    }

    // ============================================
    // Health Centers API
    // ============================================

    public function getHealthCenters()
    {
        $centers = CentreSante::all(['id', 'nom', 'region', 'email', 'telephone', 'status'])->map(function($center) {
            return [
                'id' => $center->id,
                'nom' => $center->nom,
                'region' => $center->region,
                'email' => $center->email,
                'tel' => $center->telephone,
                'status' => $center->status
            ];
        });
        return response()->json(['success' => true, 'centers' => $centers]);
    }

    public function blockHealthCenter(Request $request, $id)
    {
        $center = CentreSante::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Health center not found'], 404);
        }

        $center->update(['status' => 'blocked']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'block_health_center',
            'description' => "Centre de santé {$center->nom} bloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Health center blocked successfully']);
    }

    public function unblockHealthCenter(Request $request, $id)
    {
        $center = CentreSante::find($id);
        if (!$center) {
            return response()->json(['success' => false, 'message' => 'Health center not found'], 404);
        }

        $center->update(['status' => 'active']);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'unblock_health_center',
            'description' => "Centre de santé {$center->nom} débloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Health center unblocked successfully']);
    }

    // ============================================
    // Citizens API
    // ============================================

    public function blockCitizen(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $user->update(['is_blocked' => true]);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'block_user',
            'description' => "Citoyen {$user->prenom} {$user->nom} bloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'User blocked successfully']);
    }

    public function unblockCitizen(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        $user->update(['is_blocked' => false]);

        LogActivity::create([
            'user_id' => Auth::id(),
            'action' => 'unblock_user',
            'description' => "Citoyen {$user->prenom} {$user->nom} débloqué",
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'User unblocked successfully']);
    }

    // ============================================
    // Archives API
    // ============================================

    public function getArchives()
    {
        $archives = LogActivity::latest()->limit(100)->get();
        return response()->json(['success' => true, 'archives' => $archives]);
    }

    public function getUserArchives()
    {
        $userArchives = User::where('is_deleted', true)->get();
        return response()->json(['success' => true, 'archives' => $userArchives]);
    }

    public function getCenterArchives()
    {
        $centerArchives = Centre::where('archived', true)->get();
        return response()->json(['success' => true, 'archives' => $centerArchives]);
    }

    // ============================================
    // Logs API
    // ============================================

    public function getLogs()
    {
        $logs = LogActivity::with('user')->latest()->limit(100)->get();
        return response()->json(['success' => true, 'logs' => $logs]);
    }
}
