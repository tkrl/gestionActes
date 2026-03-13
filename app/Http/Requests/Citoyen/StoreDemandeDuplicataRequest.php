<?php

namespace App\Http\Requests\Citoyen;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandeDuplicataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'original_act_number' => ['required', 'string', 'max:80'],
            'original_issue_date' => ['required', 'date', 'before_or_equal:today'],

            'reason' => ['required', Rule::in(['perte', 'deterioration', 'administratif', 'autre'])],
            'reason_other' => ['nullable', 'string', 'max:190', 'required_if:reason,autre'],

            'delivery_mode' => ['required', Rule::in(['online', 'center'])],

            'centre_id' => ['required', 'integer', 'exists:centres,id'],

            'justificatif' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'justificatif.mimes' => 'Format non supporté. Autorisé : PDF, JPG, PNG.',
            'justificatif.max' => 'Le justificatif ne doit pas dépasser 5MB.',
        ];
    }
}
