<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'source_wp_id',
        'slug',
        'group',
        'title',
        'body',
        'is_published',
        'updated_at_source',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'updated_at_source' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
