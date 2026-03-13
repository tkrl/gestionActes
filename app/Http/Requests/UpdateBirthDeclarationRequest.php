<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBirthDeclarationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $isDraft = $this->input('action') === 'draft';

        return [
            'mother_full_name' => ['required', 'string', 'max:255'],
            'mother_cni_number' => ['required', 'string', 'max:50'],

            'child_sex' => ['required', 'in:M,F'],
            'child_weight_kg' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'delivery_type' => ['required', 'in:normal,cesarienne,instrumental'],

            'birth_date' => ['required', 'date'],
            'birth_time' => ['required', 'date_format:H:i'],

            'doctor_name' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],

            'certificate_file' => array_filter([
                $isDraft ? 'nullable' : 'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ]),
        ];
    }
}
