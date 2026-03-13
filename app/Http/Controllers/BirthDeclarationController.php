<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBirthDeclarationRequest;
use App\Http\Requests\UpdateBirthDeclarationRequest;
use App\Models\BirthDeclaration;
use App\Models\Centre;
use App\Models\CentreSante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BirthDeclarationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $declarations = BirthDeclaration::query()
            ->forCurrentUser()
            ->with('civilRegistry')
            ->search($q)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.centre-sante.declarations-index', compact('declarations', 'q'));
    }

    public function create()
    {
        $centreSante = CentreSante::where('user_id', auth()->id())->first();

        return view('dashboard.centre-sante.formulaire-declaration-naissance', [
            'birthDeclaration' => null,
            'defaultDepartment' => 'Maternité',
            'centreSante' => $centreSante,
        ]);
    }

    public function store(StoreBirthDeclarationRequest $request)
    {
        $action = $request->input('action', 'submit');

        $data = $request->validated();

        // Upload certificat
        if ($request->hasFile('certificate_file')) {
            $data['certificate_path'] = $request->file('certificate_file')
                ->store('certificates', 'public');
        }

        $data['user_id'] = auth()->id();

        // Statut
        $data['status'] = $action === 'draft'
            ? BirthDeclaration::STATUS_DRAFT
            : BirthDeclaration::STATUS_AWAITING_SIGNATURE;

        $declaration = BirthDeclaration::create($data);

        // Générer l'ID dossier après création
        $declaration->dossier_number = BirthDeclaration::generateDossierNumber($declaration->id);
        $declaration->save();

        if ($action === 'draft') {
            return redirect()
                ->route('centre-sante.declarations.edit', $declaration)
                ->with('success', 'Brouillon enregistré.');
        }

        return redirect()
            ->route('centre-sante.declarations.index')
            ->with('success', 'Déclaration soumise avec succès.');
    }

    public function show(BirthDeclaration $birthDeclaration)
    {
        $this->ensureOwner($birthDeclaration);

        return view('dashboard.centre-sante.declarations-show', [
            'birthDeclaration' => $birthDeclaration,
        ]);
    }

    public function edit(BirthDeclaration $birthDeclaration)
    {
        $this->ensureOwner($birthDeclaration);

        return view('dashboard.centre-sante.formulaire-declaration-naissance', [
            'birthDeclaration' => $birthDeclaration,
            'defaultDepartment' => $birthDeclaration->department ?: 'Maternité',
        ]);
    }

    public function update(UpdateBirthDeclarationRequest $request, BirthDeclaration $birthDeclaration)
    {
        $this->ensureOwner($birthDeclaration);

        $action = $request->input('action', 'submit');

        $data = $request->validated();

        if ($request->hasFile('certificate_file')) {
            // Supprimer l'ancien fichier si existant
            if ($birthDeclaration->certificate_path) {
                Storage::disk('public')->delete($birthDeclaration->certificate_path);
            }

            $data['certificate_path'] = $request->file('certificate_file')
                ->store('certificates', 'public');
        }

        // Si on "corrige" une déclaration rejetée et on resoumet
        if ($action !== 'draft') {
            $data['status'] = BirthDeclaration::STATUS_AWAITING_SIGNATURE;
            $data['rejection_reason'] = null;
        } else {
            $data['status'] = BirthDeclaration::STATUS_DRAFT;
        }

        $birthDeclaration->update($data);

        return redirect()
            ->route('centre-sante.declarations.edit', $birthDeclaration)
            ->with('success', $action === 'draft' ? 'Brouillon mis à jour.' : 'Déclaration mise à jour et prête pour signature.');
    }

    private function ensureOwner(BirthDeclaration $birthDeclaration): void
    {
        abort_unless($birthDeclaration->user_id === auth()->id(), 403);
    }

    /**
     * API: Récupérer les centres d'état civil par commune
     */
    public function getCivilRegistriesByCommune($commune)
    {
        $centres = Centre::where('commune', $commune)
            ->where('type', 'state_civil_registry') // Ou le type approprié pour centres d'état civil
            ->select('id', 'nom', 'commune')
            ->get();

        return response()->json($centres);
    }
}
