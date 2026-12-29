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

    /**
     * Sembunyikan duplikasi foto utama di isi artikel hasil migrasi tanpa mengubah data mentah.
     */
    public function renderedBody(): string
    {
        $body = (string) $this->body;
        $featured = (string) $this->featured_image;

        if ($body === '' || $featured === '') {
            return $body;
        }

        $quoted = preg_quote($featured, '/');
        $pattern = '/<(figure|p)\b[^>]*>\s*<img\b[^>]*\bsrc=["\']'.$quoted.'["\'][^>]*>\s*<\/\1>\s*/i';

        return ltrim((string) preg_replace($pattern, '', $body, 1));
    }
}
