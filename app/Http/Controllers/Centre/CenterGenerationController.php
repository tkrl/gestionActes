<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Acte;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CenterGenerationController extends Controller
{
    /**
     * Afficher la page de génération et archivage
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $actes = Acte::where('center_id', $centre->id)
                ->where('status', '!=', 'archivee')
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return view('centers.generation-archivage', compact('centre', 'actes'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de la page de génération', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Imprimer/Générer un acte
     */
    public function print($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return response()->json(['success' => false, 'message' => 'Centre non trouvé.'], 404);
            }

            $acte = Acte::where('center_id', $centre->id)->findOrFail($id);

            // Générer le PDF (logique à implémenter)
            // Pour l'instant, simplement retourner une réponse réussie

            Log::info('Génération d\'acte', [
                'acte_id' => $acte->id,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Acte généré avec succès.']);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération de l\'acte', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], 500);
        }
    }

    /**
     * Archiver un acte
     */
    public function archive($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return response()->json(['success' => false, 'message' => 'Centre non trouvé.'], 404);
            }

            $acte = Acte::where('center_id', $centre->id)->findOrFail($id);

            // Marquer comme archivée
            $acte->update(['status' => 'archivee', 'archived_at' => now()]);

            Log::info('Acte archivé', [
                'acte_id' => $acte->id,
                'user_id' => $user->id,
            ]);

            return response()->json(['success' => true, 'message' => 'Acte archivé avec succès.']);

        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'archivage de l\'acte', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], 500);
        }
    }
}
