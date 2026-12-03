<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'nama', 'kategori', 'deskripsi', 'tipe_media', 'sketchfab_url', 'image_path', 'tags'
    ];

    // Otomatis mengubah URL halaman Sketchfab menjadi URL Embed
    public function getSketchfabEmbedUrlAttribute(): ?string
    {
        if (!$this->sketchfab_url) return null;

        if (str_contains($this->sketchfab_url, '/embed')) {
            return $this->sketchfab_url;
        }

        if (preg_match('/([a-f0-9]{32})/', $this->sketchfab_url, $matches)) {
            return "https://sketchfab.com/models/{$matches[1]}/embed?autostart=1&ui_theme=dark";
        }

        return $this->sketchfab_url;
    }
}