<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SystemSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['open_for_opportunities', 'show_contact_form'] as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'ga_measurement_id'      => ['nullable', 'string', 'max:60'],
            'open_for_opportunities' => ['nullable', 'boolean'],
            'show_contact_form'      => ['nullable', 'boolean'],
            'portfolio_theme'        => ['required', Rule::in(['light', 'dark'])],
            'whatsapp_number'        => ['nullable', 'string', 'max:30'],
            'admin_email'            => ['nullable', 'email', 'max:150'],
            'current_password'       => ['nullable', 'string'],
            'new_password'           => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'portfolio_theme.required' => 'Tema portofolio wajib dipilih.',
            'admin_email.email'        => 'Format email administrator tidak valid.',
            'new_password.min'         => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed'   => 'Konfirmasi kata sandi baru tidak cocok.',
        ];
    }
}
