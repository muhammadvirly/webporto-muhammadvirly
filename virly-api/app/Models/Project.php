<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';

    public const CATEGORIES = [
        '3D Visualization',
        '3D Game Dev',
        'Computer Vision',
        'Web Dev',
        '2D & 3D Animation',
    ];

    public const ROLES = [
        '3D Generalist',
        'Technical Animator',
        'Environment Artist',
        'Full-Stack Dev',
        'CV Engineer',
    ];

    protected $fillable = [
        'category',
        'title',
        'role',
        'description',
        'thumbnail_path',
        'tech_stack',
        'is_published',
        'is_featured',
        'notify_channels',
        'sort_order',
    ];

    protected $casts = [
        'tech_stack'      => 'array',
        'notify_channels' => 'array',
        'is_published'    => 'boolean',
        'is_featured'     => 'boolean',
        'sort_order'      => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest();
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('storage/' . $this->thumbnail_path) : null;
    }
}
