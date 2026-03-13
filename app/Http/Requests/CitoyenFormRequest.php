<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CitoyenFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prenom' => 'required|string|min:2|max:50',
            'nom' => 'required|string|min:2|max:50',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|regex:/^\+237\s?[1-9]\d{2}\s?\d{3}\s?\d{3}$/|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
            'accept_terms' => 'sometimes|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'prenom.required' => 'Le prénom est obligatoire.',
            'nom.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le téléphone est obligatoire.',
            'phone.regex' => 'Le téléphone doit être au format +237 XXX XXX XXX (espaces optionnels).',
            'phone.unique' => 'Ce numéro est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'accept_terms.accepted' => 'Vous devez accepter les conditions d\'utilisation.',
        ];
    }

    /**
     * Format de réponse quand la validation échoue.
     * Supporte à la fois les requêtes classiques (redirect back) et JSON (API/fetch).
     */
    protected function failedValidation(Validator $validator): void
    {
        $errors = $validator->errors();

        if ($this->expectsJson() || $this->wantsJson()) {
            throw new HttpResponseException(response()->json([
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422));
        }

        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($errors)
                ->withInput()
                ->with('error', 'Veuillez corriger les erreurs.')
        );
    }
}
