<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Demande;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CenterDemandesController extends Controller
{
    /**
     * Lister les demandes
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $demandes = Demande::where('center_id', $centre->id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return view('centers.demandes.index', compact('centre', 'demandes'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des demandes', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Afficher détails d'une demande
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $demande = Demande::where('center_id', $centre->id)->findOrFail($id);

            return view('centers.demandes.show', compact('centre', 'demande'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de la demande', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Demande non trouvée.');
        }
    }

    /**
     * Valider une demande
     */
    public function validate($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $demande = Demande::where('center_id', $centre->id)->findOrFail($id);

            // Marquer comme validée
            $demande->update(['status' => 'validee']);

            Log::info('Demande validée', [
                'demande_id' => $demande->id,
                'user_id' => $user->id,
            ]);

            return back()->with('success', 'Demande validée avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la validation de la demande', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Rejeter une demande
     */
    public function reject($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $demande = Demande::where('center_id', $centre->id)->findOrFail($id);

            // Marquer comme rejetée
            $demande->update(['status' => 'rejetee']);

            Log::info('Demande rejetée', [
                'demande_id' => $demande->id,
                'user_id' => $user->id,
            ]);

            return back()->with('success', 'Demande rejetée.');

        } catch (\Exception $e) {
            Log::error('Erreur lors du rejet de la demande', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }
}
