<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // Récupérer les statistiques avec cache (5 minutes)
        $stats = Cache::remember('user_stats_' . $user->id, 300, function () use ($user) {
            return $this->getUserStats($user->id);
        });

        // Demandes récentes
        $recentDemandes = Demande::query()
            ->ownedBy($user->id)
            ->with('centre')
            ->latest()
            ->limit(5)
            ->get();


        // Notifications non lues (safeguard si la table notifications est absente)
        $unreadNotifications = 0;
        try {
            if (Schema::hasTable('notifications')) {
                $unreadNotifications = $user->unreadNotifications()->count();
            }
        } catch (\Exception $e) {
            // Si quelque chose échoue (connexion, sqlite sans table...), on ignore et garde 0
            $unreadNotifications = 0;
        }

        // Prochaines étapes (demandes en attente de pièces)
        $pendingActions = Demande::query()
            ->ownedBy($user->id)
            ->where('status', Demande::STATUS_PIECES_MANQUANTES)
            ->count();

        return view('citoyen.dashboard-citoyen', compact(
            'user',
            'stats',
            'recentDemandes',
            'unreadNotifications',
            'pendingActions'
        ));
    }

    /**
     * Rafraîchir les statistiques (AJAX)
     */
    public function refreshStats(Request $request)
    {
        $user = $request->user();

        // Forcer le rafraîchissement du cache
        Cache::forget('user_stats_' . $user->id);

        $stats = $this->getUserStats($user->id);

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Obtenir les statistiques de l'utilisateur
     */
    private function getUserStats(int $userId): array
    {
        $base = Demande::query()->ownedBy($userId);

        return [
            'total' => (clone $base)->count(),
            'en_attente' => (clone $base)->where('status', Demande::STATUS_EN_ATTENTE)->count(),
            'en_cours' => (clone $base)->where('status', Demande::STATUS_EN_COURS)->count(),
            'pieces_manquantes' => (clone $base)->where('status', Demande::STATUS_PIECES_MANQUANTES)->count(),
            'validee' => (clone $base)->whereIn('status', [
                Demande::STATUS_VALIDEE,
                Demande::STATUS_DISPONIBLE
            ])->count(),
            'rejetee' => (clone $base)->where('status', Demande::STATUS_REJETEE)->count(),

            // Pourcentage de réussite
            'taux_reussite' => $this->calculateSuccessRate($base),

            // Délai moyen de traitement
            'delai_moyen' => $this->calculateAverageProcessingTime($base),
        ];
    }

    /**
     * Calculer le taux de réussite
     */
    private function calculateSuccessRate($query): float
    {
        $total = (clone $query)->count();
        if ($total === 0) {
            return 0;
        }

        $success = (clone $query)->whereIn('status', [
            Demande::STATUS_VALIDEE,
            Demande::STATUS_DISPONIBLE
        ])->count();

        return round(($success / $total) * 100, 1);
    }

    /**
     * Calculer le délai moyen de traitement (en jours)
     */
    private function calculateAverageProcessingTime($query): float
    {
        $processed = (clone $query)
            ->whereNotNull('processed_at')
            ->whereNotNull('created_at')
            ->get();

        if ($processed->isEmpty()) {
            return 0;
        }

        $totalDays = $processed->sum(function ($demande) {
            return $demande->created_at->diffInDays($demande->processed_at);
        });

        return round($totalDays / $processed->count(), 1);
    }

    /**
     * Recherche rapide (AJAX)
     */
    public function quickSearch(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);

        $user = $request->user();
        $query = $request->input('q');

        $results = Demande::query()
            ->ownedBy($user->id)
            ->where(function ($q) use ($query) {
                $q->where('reference', 'like', "%{$query}%")
                  ->orWhere('tracking_number', 'like', "%{$query}%")
                  ->orWhereRaw("JSON_EXTRACT(payload, '$.child_last_name') like ?", ["%{$query}%"])
                  ->orWhereRaw("JSON_EXTRACT(payload, '$.child_first_name') like ?", ["%{$query}%"]);
            })
            ->with('centre')
            ->limit(5)
            ->get()
            ->map(function ($demande) {
                return [
                    'id' => $demande->id,
                    'reference' => $demande->reference,
                    'type' => $demande->type_label,
                    'status' => $demande->status_label,
                    'status_color' => $demande->status_color,
                    'url' => route('citoyen.demandes.show', $demande),
                ];
            });

        return response()->json([
            'success' => true,
            'results' => $results
        ]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markNotificationsAsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notifications marquées comme lues'
        ]);
    }
}
