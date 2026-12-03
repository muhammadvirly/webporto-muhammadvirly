<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PipelineStep extends Model
{
    protected $table = 'pipeline_steps';

    protected $fillable = [
        'step_number',
        'title',
        'description',
        'tools',
        'tags',
        'icon',
        'accent_color',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'tools'      => 'array',
        'tags'       => 'array',
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('step_number');
    }
}