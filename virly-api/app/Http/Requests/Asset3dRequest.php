<?php

namespace App\Http\Requests;

use App\Models\Asset3d;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Asset3dRequest extends FormRequest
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

        if ($this->has('sketchfab_uid')) {
            $raw = trim((string) $this->input('sketchfab_uid'));
            $this->merge([
                'sketchfab_uid' => $raw !== '' ? Asset3d::extractSketchfabUid($raw) : null,
            ]);
        }
    }

    public function rules(): array
    {
        $asset = $this->route('asset');
        $displayMode = $this->input('display_mode', $asset?->display_mode ?? 'image');
        $needsImageFile = $displayMode === 'image' && (!$asset || !$asset->image_path);

        return [
            'name'          => ['required', 'string', 'max:255'],
            'category'      => ['required', Rule::in(Asset3d::CATEGORIES)],
            'description'   => ['nullable', 'string', 'max:2000'],
            'display_mode'  => ['required', Rule::in(['image', 'sketchfab'])],
            'image_file'    => [$needsImageFile ? 'required' : 'nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:10240'],
            'sketchfab_uid' => ['nullable', 'required_if:display_mode,sketchfab', 'string', 'max:255'],
            'is_active'     => ['nullable', 'boolean'],
            'sort_order'    => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'Nama aset 3D wajib diisi.',
            'category.required'         => 'Kategori aset 3D wajib dipilih.',
            'category.in'               => 'Kategori tidak valid.',
            'image_file.required'       => 'Berkas gambar wajib diunggah untuk mode gambar.',
            'image_file.image'          => 'File yang diunggah harus berupa gambar (PNG, JPG, WEBP).',
            'sketchfab_uid.required_if' => 'UID atau URL Sketchfab wajib diisi untuk mode Sketchfab.',
        ];
    }
}
