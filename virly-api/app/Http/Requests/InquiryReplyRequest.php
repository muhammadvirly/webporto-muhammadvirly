<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InquiryReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'action'        => ['required', Rule::in(['draft', 'send'])],
            'reply_content' => ['required_if:action,send', 'nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reply_content.required_if' => 'Isi balasan wajib ditulis sebelum mengirim.',
        ];
    }
}
