<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use App\Models\Acte;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CenterArchivesController extends Controller
{
    /**
     * Lister les archives
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $archives = Acte::where('center_id', $centre->id)
                ->where('status', 'archivee')
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return view('centers.archives.index', compact('centre', 'archives'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des archives', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Afficher une archive
     */
    public function show($id)
    {
        try {
            $user = Auth::user();
            $centre = Centre::where('user_id', $user->id)->first();

            if (!$centre) {
                return redirect()->route('centre.dashboard')->with('error', 'Centre non trouvé.');
            }

            $archive = Acte::where('center_id', $centre->id)
                ->where('status', 'archivee')
                ->findOrFail($id);

            return view('centers.archives.show', compact('centre', 'archive'));

        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement de l\'archive', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Archive non trouvée.');
        }
    }
}
