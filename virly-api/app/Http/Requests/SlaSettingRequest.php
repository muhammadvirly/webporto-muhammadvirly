<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SlaSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('sla_auto_notify')) {
            $this->merge([
                'sla_auto_notify' => filter_var($this->input('sla_auto_notify'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'sla_target_hours'  => ['required', 'integer', 'min:1', 'max:168'],
            'sla_warning_hours' => ['required', 'integer', 'min:1', 'max:72'],
            'sla_auto_notify'   => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'sla_target_hours.required'  => 'Target SLA wajib diisi.',
            'sla_target_hours.min'       => 'Target SLA minimal 1 jam.',
            'sla_warning_hours.required' => 'Batas peringatan SLA wajib diisi.',
        ];
    }
}
