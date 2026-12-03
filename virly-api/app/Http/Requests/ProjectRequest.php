<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['is_published', 'is_featured'] as $boolField) {
            if ($this->has($boolField)) {
                $this->merge([
                    $boolField => filter_var($this->input($boolField), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
                ]);
            }
        }

        if ($this->has('tech_stack') && is_string($this->input('tech_stack'))) {
            $decoded = json_decode($this->input('tech_stack'), true);
            if (is_array($decoded)) {
                $this->merge(['tech_stack' => $decoded]);
            }
        }

        if ($this->has('notify_channels') && is_string($this->input('notify_channels'))) {
            $decoded = json_decode($this->input('notify_channels'), true);
            $this->merge(['notify_channels' => is_array($decoded) ? $decoded : []]);
        }
    }

    public function rules(): array
    {
        return [
            'category'          => ['required', Rule::in(Project::CATEGORIES)],
            'title'             => ['required', 'string', 'max:255'],
            'role'              => ['required', 'string', 'max:100'],
            'description'       => ['required', 'string', 'max:280'],
            'thumbnail_file'    => ['nullable', 'image', 'mimes:png,webp,jpg,jpeg', 'max:5120'],
            'tech_stack'        => ['required', 'array', 'min:1'],
            'tech_stack.*'      => ['required', 'string', 'max:100'],
            'is_published'      => ['nullable', 'boolean'],
            'is_featured'       => ['nullable', 'boolean'],
            'notify_channels'   => ['nullable', 'array'],
            'notify_channels.*' => ['string', 'max:50'],
            'sort_order'        => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.required'    => 'Kategori proyek wajib dipilih.',
            'title.required'       => 'Judul proyek wajib diisi.',
            'role.required'        => 'Peran teknis wajib dipilih.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'description.max'      => 'Deskripsi proyek maksimal 280 karakter.',
            'thumbnail_file.image' => 'Thumbnail harus berupa gambar (PNG, WEBP, atau JPG).',
            'thumbnail_file.max'   => 'Ukuran thumbnail maksimal 5 MB.',
            'tech_stack.required'  => 'Minimal satu stack teknologi wajib dipilih.',
        ];
    }
}
