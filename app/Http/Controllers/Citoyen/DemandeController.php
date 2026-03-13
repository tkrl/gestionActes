<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use App\Models\Demande;
use App\Notifications\DemandeStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DemandeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    /**
     * Vérifier que l'utilisateur est propriétaire de la demande
     */
    private function assertOwner(Demande $demande): void
    {
        abort_unless($demande->user_id === auth()->id(), 403);
    }

    /**
     * Liste des demandes avec filtres
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $query = Demande::query()
            ->ownedBy($userId)
            ->with('centre')
            ->latest();

        // keep track of current filters for the view
        $q = $request->q ?? '';
        $status = $request->status ?? null;

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Recherche textuelle
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%");
            });
        }

        $demandes = $query->paginate(15)->withQueryString();

        // Statistiques pour les filtres
        $stats = $this->getFilterStats($userId);

        return view('citoyen.demandes.index', compact('demandes', 'stats', 'q', 'status'));
    }

    /**
     * Détail d'une demande
     */
    public function show(Demande $demande)
    {
        $this->assertOwner($demande);

        $demande->load(['centre', 'statusHistories' => function ($q) {
            $q->latest()->limit(10);
        }]);

        // Suggestions de demandes similaires
        $similarDemandes = Demande::query()
            ->ownedBy($demande->user_id)
            ->where('id', '!=', $demande->id)
            ->where('type', $demande->type)
            ->latest()
            ->limit(3)
            ->get();

        return view('citoyen.demandes.show', compact('demande', 'similarDemandes'));
    }

    /**
     * Télécharger le PDF de la demande
     */
    public function downloadPdf(Demande $demande)
    {
        $this->assertOwner($demande);

        abort_unless($demande->isDownloadable(), 403);

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                $demande->type === Demande::TYPE_DUPLICATA 
                    ? 'pdf.demande_duplicata' 
                    : 'pdf.demande_acte',
                [
                    'demande' => $demande,
                    'citoyen' => $demande->user,
                    'centre' => $demande->centre,
                    'payload' => $demande->payload ?? [],
                ]
            )->setPaper('a4');

            return $pdf->download("demande-{$demande->reference}.pdf");
            
        } catch (\Exception $e) {
            logger()->error('Erreur génération PDF', [
                'demande' => $demande->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Erreur lors de la génération du PDF. Veuillez réessayer.');
        }
    }

    /**
     * Formulaire pour ajouter des pièces manquantes
     */
    public function editMissingDocuments(Demande $demande)
    {
        $this->assertOwner($demande);

        abort_unless($demande->canAddDocuments(), 403);

        return view('citoyen.demandes.pieces-manquantes', compact('demande'));
    }

    /**
     * Soumettre les pièces manquantes
     */
    public function updateMissingDocuments(Request $request, Demande $demande)
    {
        $this->assertOwner($demande);

        abort_unless($demande->canAddDocuments(), 403);

        $validated = $request->validate([
            'extra_documents' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        DB::beginTransaction();

        try {
            $file = $validated['extra_documents'];
            $path = $file->storeAs(
                "private/demandes/{$demande->reference}", 
                'pieces_complementaires_' . time() . '.pdf'
            );

            // Sauvegarder l'ancien chemin si existant
            if ($demande->extra_documents_path) {
                Storage::delete($demande->extra_documents_path);
            }

            $demande->extra_documents_path = $path;
            $demande->updateStatus(
                Demande::STATUS_EN_ATTENTE,
                'Pièces complémentaires soumises par le citoyen'
            );

            DB::commit();

            return redirect()
                ->route('citoyen.demandes.show', $demande)
                ->with('success', 'Vos pièces complémentaires ont été transmises avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            logger()->error('Erreur upload pièces', [
                'demande' => $demande->id,
                'error' => $e->getMessage()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'envoi des fichiers. Veuillez réessayer.');
        }
    }

    /**
     * Annuler une demande (si en attente)
     */
    public function cancel(Demande $demande)
    {
        $this->assertOwner($demande);

        if (!in_array($demande->status, [Demande::STATUS_EN_ATTENTE, Demande::STATUS_PIECES_MANQUANTES])) {
            return back()->with('error', 'Cette demande ne peut plus être annulée.');
        }

        DB::beginTransaction();

        try {
            // Supprimer les fichiers
            if ($demande->uploaded_documents_path) {
                Storage::delete($demande->uploaded_documents_path);
            }
            if ($demande->extra_documents_path) {
                Storage::delete($demande->extra_documents_path);
            }

            $demande->updateStatus(
                Demande::STATUS_REJETEE,
                'Demande annulée par le citoyen'
            );

            DB::commit();

            return redirect()
                ->route('citoyen.demandes.index')
                ->with('success', 'Votre demande a été annulée.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            logger()->error('Erreur annulation demande', [
                'demande' => $demande->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Erreur lors de l\'annulation. Veuillez réessayer.');
        }
    }

    /**
     * Exporter les demandes au format CSV/Excel
     */
    public function export(Request $request)
    {
        $userId = $request->user()->id;

        $demandes = Demande::query()
            ->ownedBy($userId)
            ->with('centre')
            ->latest()
            ->get()
            ->map(function ($demande) {
                return [
                    'Référence' => $demande->reference,
                    'Suivi' => $demande->tracking_number,
                    'Type' => $demande->type_label,
                    'Statut' => $demande->status_label,
                    'Centre' => $demande->centre?->name,
                    'Date création' => $demande->created_at?->format('d/m/Y H:i'),
                    'Date traitement' => $demande->processed_at?->format('d/m/Y H:i'),
                ];
            });

        // Créer le fichier CSV
        $filename = 'mes_demandes_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // Ajouter le BOM pour Excel
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // En-têtes
        fputcsv($handle, array_keys($demandes->first() ?? []), ';');
        
        // Données
        foreach ($demandes as $demande) {
            fputcsv($handle, array_values($demande), ';');
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    /**
     * Obtenir les statistiques pour les filtres
     */
    private function getFilterStats(int $userId): array
    {
        $base = Demande::query()->ownedBy($userId);

        return [
            'total' => (clone $base)->count(),
            'en_attente' => (clone $base)->where('status', Demande::STATUS_EN_ATTENTE)->count(),
            'en_cours' => (clone $base)->where('status', Demande::STATUS_EN_COURS)->count(),
            'pieces_manquantes' => (clone $base)->where('status', Demande::STATUS_PIECES_MANQUANTES)->count(),
            'validee' => (clone $base)->whereIn('status', [Demande::STATUS_VALIDEE, Demande::STATUS_DISPONIBLE])->count(),
            'rejetee' => (clone $base)->where('status', Demande::STATUS_REJETEE)->count(),
            
            'actes_naissance' => (clone $base)->where('type', Demande::TYPE_ACTE)->count(),
            'duplicatas' => (clone $base)->where('type', Demande::TYPE_DUPLICATA)->count(),
            
            'this_month' => (clone $base)->whereMonth('created_at', now()->month)->count(),
        ];
    }
}