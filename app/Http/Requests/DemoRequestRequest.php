<?php

namespace App\Http\Requests;

use App\Models\DemoRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DemoRequestRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'product' => ['nullable', 'string', 'exists:products,slug'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['required', 'string', 'max:160'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'company_size' => ['nullable', Rule::in(array_keys(DemoRequest::companySizes()))],
            'message' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'nom complet',
            'company' => 'entreprise',
            'job_title' => 'fonction',
            'company_size' => 'taille de l\'entreprise',
            'consent' => 'consentement',
        ];
    }
}
