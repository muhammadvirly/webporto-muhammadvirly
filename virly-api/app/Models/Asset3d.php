<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Asset3d extends Model
{
    protected $table = 'assets_3d';

    public const CATEGORIES = [
        'Karakter',
        'Property/Prop',
        'Environment',
        'Kendaraan/Senjata',
    ];

    protected $fillable = [
        'name',
        'category',
        'description',
        'display_mode',
        'image_path',
        'sketchfab_uid',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function getSketchfabEmbedUrlAttribute(): ?string
    {
        return self::buildSketchfabEmbedUrl($this->sketchfab_uid);
    }

    public static function extractSketchfabUid(?string $input): ?string
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return null;
        }

        // Cocokkan UID 32 hex karakter dari URL Sketchfab (model/embed/3d-models)
        if (preg_match('/([a-f0-9]{32})/i', $raw, $matches)) {
            return strtolower($matches[1]);
        }

        // Jika berbentuk URL /3d-models/<slug-id> atau /models/<id>
        if (preg_match('#sketchfab\.com/(?:3d-models|models)/([^/?\#]+)#i', $raw, $matches)) {
            $segment = $matches[1];
            if (str_contains($segment, '-')) {
                $parts = explode('-', $segment);
                return end($parts);
            }
            return $segment;
        }

        return $raw;
    }

    public static function buildSketchfabEmbedUrl(?string $uidOrUrl): ?string
    {
        $raw = trim((string) $uidOrUrl);
        if ($raw === '') {
            return null;
        }

        if (str_contains($raw, 'sketchfab.com/models/') && str_contains($raw, '/embed')) {
            return $raw;
        }

        $uid = self::extractSketchfabUid($raw);
        if (!$uid) {
            return null;
        }

        return "https://sketchfab.com/models/{$uid}/embed?autostart=0&ui_theme=dark";
    }
}
