<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('remove_avatar')) {
            $this->merge([
                'remove_avatar' => filter_var($this->input('remove_avatar'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }

        foreach (['social_artstation', 'social_sketchfab', 'social_github', 'social_linkedin', 'social_instagram'] as $field) {
            if ($this->has($field)) {
                $val = trim((string) $this->input($field));
                if ($val !== '' && !preg_match('#^https?://#i', $val)) {
                    if ($field === 'social_instagram' && str_starts_with($val, '@')) {
                        $val = 'https://instagram.com/' . ltrim($val, '@');
                    } else {
                        $val = 'https://' . $val;
                    }
                }
                $this->merge([$field => $val !== '' ? $val : null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'profile_avatar_file'   => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'remove_avatar'         => ['nullable', 'boolean'],
            'profile_name'          => ['required', 'string', 'max:120'],
            'profile_role'          => ['required', 'string', 'max:120'],
            'profile_availability'  => ['required', 'string', 'max:120'],
            'profile_email'         => ['required', 'email', 'max:150'],
            'profile_location'      => ['required', 'string', 'max:120'],
            'profile_joined_period' => ['required', 'string', 'max:100'],
            'profile_skills'        => ['required', 'string', 'max:255'],
            'profile_bio'           => ['required', 'string', 'max:500'],
            'social_artstation'     => ['nullable', 'url', 'max:255'],
            'social_sketchfab'      => ['nullable', 'url', 'max:255'],
            'social_github'         => ['nullable', 'url', 'max:255'],
            'social_linkedin'       => ['nullable', 'url', 'max:255'],
            'social_instagram'      => ['nullable', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'profile_avatar_file.image'    => 'Foto profil harus berupa gambar (PNG, JPG, atau WEBP).',
            'profile_avatar_file.max'      => 'Ukuran foto profil maksimal 5 MB.',
            'profile_name.required'        => 'Nama lengkap wajib diisi.',
            'profile_role.required'        => 'Peran / spesialisasi wajib diisi.',
            'profile_availability.required'=> 'Status ketersediaan wajib dipilih.',
            'profile_email.required'       => 'Email studio wajib diisi.',
            'profile_email.email'          => 'Format email studio tidak valid.',
            'profile_location.required'    => 'Lokasi wajib diisi.',
            'profile_joined_period.required'=> 'Periode bergabung wajib diisi.',
            'profile_skills.required'      => 'Keahlian utama wajib diisi.',
            'profile_bio.required'         => 'Bio & deskripsi singkat wajib diisi.',
            'social_artstation.url'        => 'URL ArtStation tidak valid.',
            'social_sketchfab.url'         => 'URL Sketchfab tidak valid.',
            'social_github.url'            => 'URL GitHub tidak valid.',
            'social_linkedin.url'          => 'URL LinkedIn tidak valid.',
            'social_instagram.url'         => 'URL Instagram tidak valid.',
        ];
    }
}
