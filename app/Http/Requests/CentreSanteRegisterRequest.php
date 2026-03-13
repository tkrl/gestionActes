<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CentreSanteRegisterRequest extends FormRequest
{
    /**
     * Déterminer si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtenir les règles de validation.
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'type' => 'required|string|in:hopital_general,clinique,cms,maternite',
            'code_agrement' => 'required|string|unique:centre_santes,code_agrement|max:100',
            'directeur' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'commune' => 'nullable|string|max:255',
            'quartier' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email|unique:centre_santes,email|max:255',
            'telephone' => 'required|string|unique:centre_santes,telephone|max:20',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ];
    }

    /**
     * Obtenir les messages de validation personnalisés.
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du centre est requis.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'type.required' => 'Le type de centre est requis.',
            'type.in' => 'Le type de centre sélectionné est invalide.',

            'departement.max' => 'Le département ne peut pas dépasser 255 caractères.',

            'code_agrement.required' => 'Le code d\'agrément est requis.',
            'code_agrement.unique' => 'Ce code d\'agrément existe déjà.',
            'code_agrement.max' => 'Le code d\'agrément ne peut pas dépasser 100 caractères.',

            'directeur.required' => 'Le nom du directeur est requis.',
            'directeur.max' => 'Le nom du directeur ne peut pas dépasser 255 caractères.',

            'region.required' => 'La région est requise.',
            'region.max' => 'La région ne peut pas dépasser 255 caractères.',

            'departement.required' => 'Le département est requis.',
            'departement.max' => 'Le département ne peut pas dépasser 255 caractères.',

            'ville.required' => 'La ville est requise.',
            'ville.max' => 'La ville ne peut pas dépasser 255 caractères.',

            'quartier.max' => 'Le quartier ne peut pas dépasser 255 caractères.',

            'commune.max' => 'La commune ne peut pas dépasser 255 caractères.',

            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères.',

            'telephone.required' => 'Le numéro de téléphone est requis.',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
            'telephone.max' => 'Le téléphone ne peut pas dépasser 20 caractères.',

            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',

            'password_confirmation.required' => 'La confirmation du mot de passe est requise.',
            'password_confirmation.min' => 'La confirmation doit contenir au moins 8 caractères.',
        ];
    }
}
