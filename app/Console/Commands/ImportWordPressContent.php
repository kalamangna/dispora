<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportWordPressContent extends Command
{
    protected $signature = 'wp:import {file=database/seeders/data/wordpress-content.json : Lokasi berkas JSON hasil ekspor konten publik WordPress} {--dry-run : Simulasi tanpa menulis ke basis data}';

    protected $description = 'Impor berita dan halaman publik dari ekspor JSON WordPress ke basis data lokal secara idempoten.';

    public function handle(): int
    {
        $path = (string) $this->argument('file');
        if (! str_starts_with($path, '/')) {
            $path = base_path($path);
        }

        if (! is_file($path)) {
            $this->error("Berkas tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $payload = json_decode((string) file_get_contents($path), true);
        if (! is_array($payload)) {
            $this->error('Isi berkas JSON tidak valid.');

            return self::FAILURE;
        }

        $posts = is_array($payload['posts'] ?? null) ? $payload['posts'] : [];
        $pages = is_array($payload['pages'] ?? null) ? $payload['pages'] : [];
        $dryRun = (bool) $this->option('dry-run');

        $postCount = 0;
        foreach ($posts as $item) {
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $sourceId = isset($item['source_wp_id']) ? (int) $item['source_wp_id'] : null;
            $rawSlug = trim((string) ($item['slug'] ?? ''));
            $slug = Str::slug($rawSlug !== '' ? $rawSlug : $title);
            if ($slug === '') {
                $slug = 'berita-'.($sourceId ?? ($postCount + 1));
            }

            $cleanBody = HtmlSanitizer::clean((string) ($item['body'] ?? ''));
            $rawExcerpt = trim((string) ($item['excerpt'] ?? ''));
            $excerpt = $rawExcerpt !== ''
                ? HtmlSanitizer::excerpt($rawExcerpt, 180)
                : HtmlSanitizer::excerpt($cleanBody, 180);

            $featuredImage = $this->sanitizeImageUrl($item['featured_image'] ?? null);
            if ($featuredImage === null && preg_match('/<img[^>]+src="([^"]+)"/i', $cleanBody, $imgMatch) === 1) {
                $featuredImage = $this->sanitizeImageUrl($imgMatch[1]);
            }

            if (! $dryRun) {
                Post::updateOrCreate(
                    ['source_wp_id' => $sourceId],
                    [
                        'slug' => $this->resolveUniqueSlug(Post::class, $slug, $sourceId),
                        'title' => $title,
                        'excerpt' => $excerpt !== '' ? $excerpt : null,
                        'body' => $cleanBody,
                        'featured_image' => $featuredImage,
                        'published_at' => $item['published_at'] ?? null,
                        'updated_at_source' => $item['updated_at_source'] ?? null,
                    ]
                );
            }

            $postCount++;
        }

        $pageCount = 0;
        foreach ($pages as $item) {
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $sourceId = isset($item['source_wp_id']) ? (int) $item['source_wp_id'] : null;
            $slug = Str::slug((string) ($item['slug'] ?? $title));
            $group = in_array($item['group'] ?? '', ['profil', 'dokumen', 'arsip'], true)
                ? (string) $item['group']
                : 'profil';

            $cleanBody = HtmlSanitizer::clean((string) ($item['body'] ?? ''));

            if (! $dryRun) {
                Page::updateOrCreate(
                    ['source_wp_id' => $sourceId],
                    [
                        'slug' => $this->resolveUniqueSlug(Page::class, $slug, $sourceId),
                        'group' => $group,
                        'title' => $title,
                        'body' => $cleanBody,
                        'updated_at_source' => $item['updated_at_source'] ?? null,
                    ]
                );
            }

            $pageCount++;
        }

        $prefix = $dryRun ? '[DRY RUN] ' : '';
        $this->info("{$prefix}Selesai memproses {$postCount} berita dan {$pageCount} halaman.");

        return self::SUCCESS;
    }

    protected function resolveUniqueSlug(string $modelClass, string $baseSlug, ?int $sourceId): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($sourceId !== null, fn ($q) => $q->where('source_wp_id', '!=', $sourceId))
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    protected function sanitizeImageUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/images/') && ! str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($trimmed, PHP_URL_HOST));

        if ($scheme !== 'https' || $host !== 'dispora.sinjaikab.go.id') {
            return null;
        }

        return $trimmed;
    }
}
