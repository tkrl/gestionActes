<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AdminLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|regex:/^\\+?237\\s?[1-9]\\d{2}\\s?\\d{3}\\s?\\d{3}$/',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Format d\'email invalide.',
            'phone.required' => 'Le téléphone est obligatoire.',
            'phone.regex' => 'Format téléphone invalide (+237 XXX XXX XXX).',
            'password.required' => 'Le mot de passe est obligatoire.',
        ];
    }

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
