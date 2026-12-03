<?php

namespace App\Http\Requests;

use App\Models\CareerInquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CareerInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name'     => ['required', 'string', 'max:120'],
            'sender_email'    => ['required', 'email', 'max:150'],
            'sender_role'     => ['nullable', 'string', 'max:120'],
            'organization'    => ['nullable', 'string', 'max:150'],
            'category'        => ['required', Rule::in(CareerInquiry::CATEGORIES)],
            'engagement_type' => ['nullable', 'string', 'max:80'],
            'subject'         => ['required', 'string', 'max:200'],
            'message'         => ['required', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sender_name.required'  => 'Nama pengirim wajib diisi.',
            'sender_email.required' => 'Email pengirim wajib diisi.',
            'sender_email.email'    => 'Format email tidak valid.',
            'category.required'     => 'Kategori pesan wajib dipilih.',
            'subject.required'      => 'Subjek pesan wajib diisi.',
            'message.required'      => 'Isi pesan wajib diisi.',
        ];
    }
}
