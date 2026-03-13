<?php

namespace App\Http\Requests\Citoyen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandeActeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            // Numéro de suivi de l'acte (si disponible)
            'act_tracking_number' => ['nullable', 'string', 'max:60'],

            // Enfant
            'child_last_name' => ['required', 'string', 'max:120'],
            'child_first_name' => ['required', 'string', 'max:120'],
            'child_gender' => ['required', Rule::in(['M', 'F'])],
            'child_birth_date' => ['required', 'date', 'before_or_equal:today'],
            'child_birth_place' => ['required', 'string', 'max:190'],

            // Père
            'father_last_name' => ['nullable', 'string', 'max:120'],
            'father_first_name' => ['nullable', 'string', 'max:120'],
            'father_birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'father_birth_place' => ['nullable', 'string', 'max:190'],
            'father_profession' => ['nullable', 'string', 'max:190'],
            'father_residence' => ['nullable', 'string', 'max:190'],

            // Mère
            'mother_last_name' => ['required', 'string', 'max:120'],
            'mother_first_name' => ['required', 'string', 'max:120'],
            'mother_birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'mother_birth_place' => ['nullable', 'string', 'max:190'],
            'mother_profession' => ['nullable', 'string', 'max:190'],
            'mother_residence' => ['nullable', 'string', 'max:190'],

            // Statut matrimonial
            'marital_status' => ['required', Rule::in(['marie', 'celibataire'])],

            // Localisation
            'birth_region' => ['required', 'string', 'max:120'],
            'birth_department' => ['required', 'string', 'max:120'],
            'birth_commune' => ['required', 'string', 'max:120'],
            'birth_locality' => ['nullable', 'string', 'max:120'],

            // Centre
            'centre_id' => ['required', 'integer', 'exists:centres,id'],

            // Pièces justificatives (PDF individuels - max 1 Mo chacun)
            // Pour parents mariés
            'pdf_1' => ['nullable', 'required_if:marital_status,marie', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_2' => ['nullable', 'required_if:marital_status,marie', 'file', 'mimes:pdf', 'max:1024'],

            // Pour parents non mariés
            'pdf_3' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_4' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_5' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_6' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_7' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
            'pdf_8' => ['nullable', 'required_if:marital_status,celibataire', 'file', 'mimes:pdf', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'pieces_justificatives.mimes' => 'Le fichier des pièces justificatives doit être un PDF.',
            'centre_id.exists' => "Le centre d'état civil sélectionné est invalide.",
        ];
    }
}
