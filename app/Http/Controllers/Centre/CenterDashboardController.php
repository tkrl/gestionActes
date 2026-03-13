<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Acte;
use App\Models\Demande;
use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CenterDashboardController extends Controller
{
    /**
     * Afficher le tableau de bord du centre d'état civil
     * GET /centre-etat-civil/dashboard
     */
    public function index()
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est un centre d'état civil (peut être 'centre-etat-civil' ou 'officier')
            if (!in_array($user->role, ['centre-etat-civil', 'officier'])) {
                Log::warning('Accès non autorisé au dashboard du centre', [
                    'user_id' => $user->id,
                    'role' => $user->role,
                ]);

                return redirect()->route('home')->with('error', 'Accès non autorisé.');
            }

            // Récupérer le centre associé
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                Log::warning('Centre non trouvé pour l\'utilisateur', [
                    'user_id' => $user->id,
                ]);

                Auth::logout();
                return redirect()->route('home')->with('error', 'Centre non trouvé.');
            }

            // Récupérer les statistiques
            $stats = [
                'total_actes' => Acte::where('center_id', $centre->id)->count(),
                'actes_ce_mois' => Acte::where('center_id', $centre->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'total_demandes' => Demande::where('center_id', $centre->id)->count(),
                'demandes_en_attente' => Demande::where('center_id', $centre->id)
                    ->whereIn('status', ['pending', 'en_attente'])
                    ->count(),
                'demandes_validees' => Demande::where('center_id', $centre->id)
                    ->where('status', 'validee')
                    ->count(),
                'demandes_rejetees' => Demande::where('center_id', $centre->id)
                    ->where('status', 'rejetee')
                    ->count(),
            ];

            // Récupérer les actes récents
            $recentActes = Acte::where('center_id', $centre->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Récupérer les demandes récentes
            $recentDemandes = Demande::where('center_id', $centre->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Enregistrer l'activité
            LogActivity::create([
                'user_id' => $user->id,
                'action' => 'dashboard_view',
                'description' => 'Accès au tableau de bord du centre d\'état civil',
                'ip_address' => request()->ip(),
            ]);

            return view('centers.dashboard', compact('centre', 'user', 'stats', 'recentActes', 'recentDemandes'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du dashboard', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Une erreur est survenue lors du chargement du tableau de bord.');
        }
    }
}
