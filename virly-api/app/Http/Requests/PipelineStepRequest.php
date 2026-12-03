<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PipelineStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('step_number')) {
            $digits = preg_replace('/\D+/', '', (string) $this->input('step_number'));
            $digits = substr($digits !== '' ? $digits : '09', -2);
            $this->merge([
                'step_number' => str_pad($digits, 2, '0', STR_PAD_LEFT),
            ]);
        }

        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'step_number'  => ['required', 'string', 'max:2'],
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string', 'max:160'],
            'tools'        => ['required', 'array', 'min:1'],
            'tools.*'      => ['required', 'string', 'max:100'],
            'tags'         => ['required', 'array', 'min:1'],
            'tags.*'       => ['required', 'string', 'max:100'],
            'icon'         => ['required', Rule::in([
                'deployed_code',
                'draw',
                'grid_4x4',
                'accessibility_new',
                'auto_awesome',
                'directions_run',
                'wb_sunny',
                'layers',
                'graphic_eq',
                'videocam',
            ])],
            'accent_color' => ['required', Rule::in([
                'orange',
                'blue',
                'terracotta',
                'slate',
                'rose',
                'amber',
                'dark',
            ])],
            'is_active'    => ['nullable', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'step_number.required' => 'Nomor langkah wajib diisi.',
            'title.required'       => 'Judul tahap pipeline wajib diisi.',
            'description.required' => 'Deskripsi SOP wajib diisi.',
            'description.max'      => 'Deskripsi SOP maksimal 160 karakter.',
        ];
    }
}
