<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Citoyen\StoreDemandeActeRequest;
use App\Models\Acte;
use App\Models\Centre;
use App\Models\Demande;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Str;

class DemandeActeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(\Illuminate\Http\Request $request)
    {
        // Les régions sont chargées via API (JS). On peut néanmoins fournir une liste initiale.
        $regions = Centre::query()
            ->whereNotNull('region')
            ->where('region', '!=', '')
            ->distinct()
            ->orderBy('region')
            ->pluck('region');

        // Récupérer une demande existante avec pièces manquantes si spécifiée
        $relatedDemande = null;
        if ($request->filled('demande_id')) {
            $relatedDemande = Demande::query()
                ->where('id', $request->demande_id)
                ->where('user_id', $request->user()->id)
                ->where('status', Demande::STATUS_PIECES_MANQUANTES)
                ->first();
        }

        return view('citoyen.acte-create', compact('regions', 'relatedDemande'));
    }

    public function store(StoreDemandeActeRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();
        $num_pdf = [1,2,3,4,5,6,7,8];

        $num_acte = "ACTE". rand(111111, 999999);
        $data['act_tracking_number'] = $num_acte;

        // 2. Boucle sur les 3 PDFs pour les stocker
        for ($i = 0; $i < count($num_pdf); $i++) {
            $pdf = 'pdf_'.$num_pdf[$i];
            if ($request->hasFile($pdf) && $request->file($pdf)->isValid()) {
                // Stockage dans storage/app/public/pdfs/
                // Le nom du fichier est généré automatiquement (unique)
                $data[$pdf] = $request->file($pdf)->store('pdfs', 'public');
            } else {
                $data[$pdf] = null;
            }
        }
    
        dd($data);

    $acte = Acte::Create($data);

        // $centre = Centre::query()->findOrFail($data['centre_id']);

        // // Déclaration tardive ?
        // $isLate = false;
        // try {
        //     $birth = new \DateTimeImmutable($data['child_birth_date']);
        //     $today = new \DateTimeImmutable('today');
        //     $diffDays = (int) $today->diff($birth)->format('%r%a');
        //     // si diffDays est négatif => futur, la validation l'empêche déjà
        //     $isLate = $diffDays > 90;
        // } catch (\Throwable $e) {
        //     $isLate = false;
        // }

        // // Pièces attendues (snapshot au moment de la soumission)
        // $requiredDocs = [];
        // $uploadedFiles = [];

        // // Référence & suivi uniques (générés avant l'upload)
        // $reference = $this->generateUniqueReference();
        // $tracking = $this->generateUniqueTrackingNumber();

        // if ($data['marital_status'] === 'marie') {
        //     $requiredDocs = [
        //         "Photocopie certifiée de l'acte de mariage",
        //         "Déclaration de naissance signée par le médecin",
        //     ];

        //     // Upload des fichiers pour parents mariés
        //     $uploadedFiles['acte_mariage_certifie'] = $request->file('acte_mariage_certifie')
        //         ->storeAs("private/demandes/{$reference}", 'acte_mariage_certifie.pdf');
        //     $uploadedFiles['declaration_naissance_medecin'] = $request->file('declaration_naissance_medecin')
        //         ->storeAs("private/demandes/{$reference}", 'declaration_naissance_medecin.pdf');

        // } else {
        //     $requiredDocs = [
        //         "Déclaration de naissance de l'enfant",
        //         "Photocopie certifiée de la CNI du père",
        //         "Photocopie certifiée de la CNI de la mère",
        //         "Photocopie certifiée de la CNI du premier témoin",
        //         "Photocopie certifiée de la CNI du deuxième témoin",
        //         "Reconnaissance de paternité certifiée",
        //     ];

        //     // Upload des fichiers pour parents non mariés
        //     $uploadedFiles['declaration_naissance_enfant'] = $request->file('declaration_naissance_enfant')
        //         ->storeAs("private/demandes/{$reference}", 'declaration_naissance_enfant.pdf');
        //     $uploadedFiles['cni_pere_certifie_celib'] = $request->file('cni_pere_certifie_celib')
        //         ->storeAs("private/demandes/{$reference}", 'cni_pere_certifie.pdf');
        //     $uploadedFiles['cni_mere_certifie_celib'] = $request->file('cni_mere_certifie_celib')
        //         ->storeAs("private/demandes/{$reference}", 'cni_mere_certifie.pdf');
        //     $uploadedFiles['cni_temoin1_certifie_celib'] = $request->file('cni_temoin1_certifie_celib')
        //         ->storeAs("private/demandes/{$reference}", 'cni_temoin1_certifie.pdf');
        //     $uploadedFiles['cni_temoin2_certifie_celib'] = $request->file('cni_temoin2_certifie_celib')
        //         ->storeAs("private/demandes/{$reference}", 'cni_temoin2_certifie.pdf');
        //     $uploadedFiles['reconnaissance_paternite_certifie'] = $request->file('reconnaissance_paternite_certifie')
        //         ->storeAs("private/demandes/{$reference}", 'reconnaissance_paternite_certifie.pdf');
        // }

        // if ($isLate) {
        //     $requiredDocs[] = "Pièce(s) supplémentaire(s) en cas de déclaration tardive (selon le centre d'état civil)";
        // }

        // $demande = Demande::create([
        //     'reference' => $reference,
        //     'tracking_number' => $tracking,
        //     'user_id' => $user->id,
        //     'type' => Demande::TYPE_ACTE,
        //     'status' => Demande::STATUS_EN_ATTENTE,
        //     'centre_id' => $centre->id,
        //     'payload' => array_merge($data, [
        //         'centre_name' => $centre->name,
        //         'is_late_declaration' => $isLate,
        //     ]),
        //     'required_documents' => $requiredDocs,
        //     'uploaded_documents_path' => json_encode($uploadedFiles),
        // ]);

        // dd($data);


        return redirect()
            ->route('citoyen.demandes.show', $demande)
            ->with('success', "Votre demande a été envoyée. Référence: {$reference} — Suivi: {$tracking}");
    }

    

    private function generateUniqueReference(): string
    {
        do {
            $reference = 'REQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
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
