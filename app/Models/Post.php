<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'source_wp_id',
        'slug',
        'title',
        'excerpt',
        'body',
        'featured_image',
        'published_at',
        'updated_at_source',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'updated_at_source' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
