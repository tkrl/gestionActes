<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Page principale du guide judiciaire
     */
    public function judiciaire()
    {
        // Statistiques des procédures (pour info)
        $stats = [
            'total_procedures' => 150, // À remplacer par des données réelles
            'delai_moyen' => '15 jours',
            'taux_succes' => '85%',
        ];

        return view('citoyen.guides.judiciaire', compact('stats'));
    }

    /**
     * Télécharger le guide en PDF
     */
    public function downloadJudiciairePdf()
    {
        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.guide_judiciaire', [
                'generated_at' => now(),
                'citoyen' => auth()->user(),
                'sections' => $this->getGuideSections(),
            ])->setPaper('a4');

            return $pdf->download("guide-procedure-judiciaire.pdf");

        } catch (\Exception $e) {
            logger()->error('Erreur génération guide PDF', [
                'user' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Erreur lors de la génération du PDF. Veuillez réessayer.');
        }
    }

    /**
     * Obtenir les sections du guide
     */
    private function getGuideSections(): array
    {
        return [
            [
                'title' => '1. Constituer le dossier',
                'items' => [
                    'Pièces d\'identité du demandeur',
                    'Tout document prouvant l\'existence de la naissance (carnet, certificat, attestations)',
                    'Déclarations / attestations de témoins (si requis)',
                    'Tout document demandé par le centre d\'état civil',
                ]
            ],
            [
                'title' => '2. Déposer la requête au tribunal compétent',
                'items' => [
                    'Déposer une requête / demande auprès de la juridiction compétente',
                    'Joindre le dossier complet',
                    'Récupérer le récépissé / numéro de dossier',
                ]
            ],
            [
                'title' => '3. Audience et décision',
                'items' => [
                    'Se présenter à l\'audience (si convoqué)',
                    'Présenter les témoignages et justificatifs',
                    'Obtenir le jugement / ordonnance',
                ]
            ],
            [
                'title' => '4. Transcription au centre d\'état civil',
                'items' => [
                    'Se rendre au centre d\'état civil avec la décision de justice',
                    'Demander la transcription / reconstitution de l\'acte',
                    'Suivre l\'émission et le retrait du nouvel acte',
                ]
            ]
        ];
    }

    /**
     * Envoyer le guide par email
     */
    public function sendByEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.guide_judiciaire', [
                'generated_at' => now(),
                'citoyen' => auth()->user(),
                'sections' => $this->getGuideSections(),
            ]);

            // Envoyer l'email
            \Mail::send([], [], function ($message) use ($request, $pdf) {
                $message->to($request->email)
                    ->subject('Guide de procédure judiciaire - MonActe.cm')
                    ->attachData($pdf->output(), 'guide-procedure-judiciaire.pdf', [
                        'mime' => 'application/pdf',
                    ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Guide envoyé avec succès'
            ]);

        } catch (\Exception $e) {
            logger()->error('Erreur envoi guide par email', [
                'user' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du guide'
            ], 500);
        }
    }
}
