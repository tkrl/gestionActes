<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Acte;
use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CenterActesController extends Controller
{
    /**
     * Lister les actes du centre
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
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return view('centers.actes.index', compact('centre', 'actes'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des actes', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Afficher détails d'un acte
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $acte = Acte::where('center_id', $centre->id)->findOrFail($id);

            return view('centers.actes.show', compact('centre', 'acte'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de l\'acte', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Acte non trouvé.');
        }
    }

    /**
     * Créer un nouvel acte
     */
    public function store()
    {
        // À implémenter selon vos besoins
        // et la formulaire de création d'acte
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            // Logique de création d'acte

            return redirect()->route('centre.actes.index')->with('success', 'Acte créé avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'acte', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }
}
