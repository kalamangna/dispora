<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'source_wp_id',
        'slug',
        'group',
        'title',
        'body',
        'updated_at_source',
    ];

    protected function casts(): array
    {
        return [
            'updated_at_source' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
