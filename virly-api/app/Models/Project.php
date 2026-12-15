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

    /**
     * Format data proyek terpublikasi menjadi struktur kartu UI yang seragam.
     *
     * @return array{
     *   id: int,
     *   category: string,
     *   title: string,
     *   role: string,
     *   year: string,
     *   description: string,
     *   thumbnail_url: ?string,
     *   tech_stack: array<int, string>,
     *   is_featured: bool,
     *   demo_url: ?string,
     *   repo_url: ?string
     * }
     */
    public function toPortfolioCardArray(): array
    {
        $demoUrl = filter_var((string) ($this->demo_url ?? ''), FILTER_VALIDATE_URL) ?: null;
        $repoUrl = filter_var((string) ($this->repo_url ?? ''), FILTER_VALIDATE_URL) ?: null;

        return [
            'id'            => (int) $this->id,
            'category'      => (string) $this->category,
            'title'         => (string) $this->title,
            'role'          => (string) ($this->role ?: '3D Generalist'),
            'year'          => (string) ($this->project_year ?? $this->created_at?->format('Y') ?? now()->format('Y')),
            'description'   => (string) $this->description,
            'thumbnail_url' => $this->thumbnail_url,
            'tech_stack'    => array_values(array_filter((array) ($this->tech_stack ?? []))),
            'is_featured'   => (bool) $this->is_featured,
            'demo_url'      => $demoUrl,
            'repo_url'      => $repoUrl,
        ];
    }
}
