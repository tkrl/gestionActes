<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Citoyen\StoreDemandeDuplicataRequest;
use App\Models\Centre;
use App\Models\Demande;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class DemandeDuplicataController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(\Illuminate\Http\Request $request)
    {
        // Récupérer tous les centres (filtre is_active si colonne existe)
        $query = Centre::query()->orderBy('name');
        
        // Vérifier si la colonne 'is_active' existe
        if (Schema::hasColumn('centres', 'is_active')) {
            $query->where('is_active', true);
        }
        
        $centres = $query->get();

        // Récupérer une demande existante avec pièces manquantes si spécifiée
        $relatedDemande = null;
        if ($request->filled('demande_id')) {
            $relatedDemande = Demande::query()
                ->where('id', $request->demande_id)
                ->where('user_id', $request->user()->id)
                ->where('status', Demande::STATUS_PIECES_MANQUANTES)
                ->first();
        }

        return view('citoyen.duplicata-create', compact('centres', 'relatedDemande'));
    }

    public function store(StoreDemandeDuplicataRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $centre = Centre::query()->findOrFail($data['centre_id']);

        $reference = $this->generateUniqueReference('DUP');
        $tracking = $this->generateUniqueTrackingNumber();

        // Upload justificatif (PDF/JPG/PNG)
        $file = $data['justificatif'];
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $path = $file->storeAs("private/demandes/{$reference}", "justificatif.{$ext}");

        unset($data['justificatif']);

        $demande = Demande::create([
            'reference' => $reference,
            'tracking_number' => $tracking,
            'user_id' => $user->id,
            'type' => Demande::TYPE_DUPLICATA,
            'status' => Demande::STATUS_EN_ATTENTE,
            'centre_id' => $centre->id,
            'payload' => array_merge($data, [
                'centre_name' => $centre->name,
            ]),
            'required_documents' => ["Justificatif (pièce d'identité ou certificat de perte)"],
            'uploaded_documents_path' => $path,
        ]);

        return redirect()
            ->route('citoyen.demandes.show', $demande)
            ->with('success', "Votre demande de duplicata a été envoyée. Référence: {$reference} — Suivi: {$tracking}");
    }

    private function generateUniqueReference(string $prefix = 'REQ'): string
    {
        do {
            $reference = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Demande::query()->where('reference', $reference)->exists());

        return $reference;
    }

    private function generateUniqueTrackingNumber(): string
    {
        do {
            $tracking = 'SUIVI-' . random_int(10000000, 99999999);
        } while (Demande::query()->where('tracking_number', $tracking)->exists());

        return $tracking;
    }
}
