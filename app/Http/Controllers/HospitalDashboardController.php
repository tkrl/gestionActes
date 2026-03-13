<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BirthDeclaration;
use App\Models\CentreSante;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class HospitalDashboardController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        
        // Charger les infos du centre de santé connecté
        $user = Auth::user();
        $centreSante = CentreSante::where('user_id', $user->id)->first();

        // Base query (stats) : toutes les déclarations du centre/hôpital connecté
        $statsBase = BirthDeclaration::query()->forCurrentUser();

        // Base query (liste) : statsBase + recherche
        $listBase = BirthDeclaration::query()
            ->forCurrentUser()
            ->search($q);

        // Stats (indépendantes de la recherche)
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $birthsToday = (clone $statsBase)->whereDate('created_at', $today)->count();

        $transmissionsInProgress = (clone $statsBase)->whereIn('status', [
            BirthDeclaration::STATUS_SENDING,
            BirthDeclaration::STATUS_AWAITING_SIGNATURE,
        ])->count();

        $totalMonth = (clone $statsBase)->whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $validatedMonth = (clone $statsBase)->whereBetween('created_at', [$monthStart, $monthEnd])
            ->where('status', BirthDeclaration::STATUS_VALIDATED)
            ->count();

        $bunecValidationRate = $totalMonth > 0 ? (int) round(($validatedMonth / $totalMonth) * 100) : 0;

        $rejectedToFix = (clone $statsBase)->where('status', BirthDeclaration::STATUS_REJECTED)->count();

        $stats = [
            'births_today' => $birthsToday,
            'transmissions_in_progress' => $transmissionsInProgress,
            'bunec_validation_rate' => $bunecValidationRate,
            'rejected_to_fix' => $rejectedToFix,

            // Champs optionnels (si vous voulez afficher des trends)
            'births_today_trend' => 0,
            'bunec_validation_trend' => 0,
            'rejected_delta' => 0,
        ];

        // Dernières déclarations (pagination courte pour l'écran dashboard)
        $recentDeclarations = (clone $listBase)
            ->orderByDesc('created_at')
            ->paginate(4)
            ->withQueryString();

        // Volume 7 derniers jours (pour le graphique)
        $start = now()->subDays(6)->startOfDay();
        $end = now()->endOfDay();

        $raw = (clone $statsBase)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $volumeLabels = [];
        $volumeValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dayString = $day->toDateString();
            $label = $day->locale('fr')->isoFormat('ddd'); // lun, mar...

            $volumeLabels[] = mb_strtoupper($label);
            $volumeValues[] = (int) ($raw[$dayString] ?? 0);
        }

        return view('dashboard.centre-sante-dashboard', [
            'q' => $q,
            'stats' => $stats,
            'recentDeclarations' => $recentDeclarations,
            'volumeLabels' => $volumeLabels,
            'volumeValues' => $volumeValues,
            'centreSante' => $centreSante,
            'hospitalName' => $centreSante?->nom ?? 'Hôpital Central',
            'hospitalSubtitle' => $centreSante?->ville ?? 'Établissement de Santé',
        ]);
    }
}
