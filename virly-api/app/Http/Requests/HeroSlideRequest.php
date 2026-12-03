<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('POST') && !$this->route('slide');

        return [
            'title'      => ['required', 'string', 'max:255'],
            'video_file' => [$isCreate ? 'required' : 'nullable', 'file', 'mimes:mp4,webm,mov', 'max:256000'],
            'is_active'  => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Judul slide wajib diisi.',
            'video_file.required' => 'Berkas video wajib diunggah.',
            'video_file.mimes'    => 'Format video harus MP4, WebM, atau MOV.',
            'video_file.max'      => 'Ukuran video maksimal 250 MB.',
        ];
    }
}
