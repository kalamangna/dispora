<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PruneUnusedPostImages extends Command
{
    protected $signature = 'posts:prune-images
        {--delete : Hapus berkas tak terpakai permanen}
        {--min-age=24 : Batas umur minimum berkas dalam jam sebelum boleh dihapus}';

    protected $description = 'Cari atau hapus gambar di public/images/posts yang tidak dipakai berita maupun halaman.';

    public function handle(): int
    {
        $directory = public_path('images/posts');
        if (! File::isDirectory($directory)) {
            $this->info('Direktori public/images/posts tidak ditemukan.');

            return self::SUCCESS;
        }

        $used = $this->collectUsedFilenames();
        $minAgeHours = max(0, (int) $this->option('min-age'));
        $cutoff = now()->subHours($minAgeHours)->getTimestamp();
        $shouldDelete = (bool) $this->option('delete');
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        $candidates = [];
        $totalBytes = 0;

        foreach (File::files($directory) as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, $allowedExtensions, true)) {
                continue;
            }

            $filename = $file->getFilename();
            if (isset($used[$filename])) {
                continue;
            }

            // Lindungi berkas yang baru diunggah agar editor Quill yang masih terbuka tidak kehilangan gambar.
            if ($file->getMTime() > $cutoff) {
                continue;
            }

            $candidates[] = $file;
            $totalBytes += $file->getSize();
        }

        if ($candidates === []) {
            $this->info('Tidak ada berkas gambar yatim yang memenuhi kriteria.');

            return self::SUCCESS;
        }

        $sizeKb = number_format($totalBytes / 1024, 1, ',', '.');

        if (! $shouldDelete) {
            $this->info('Mode pratinjau (tanpa menghapus): ditemukan '.count($candidates)." berkas ({$sizeKb} KB).");
            foreach ($candidates as $file) {
                $this->line(' - '.$file->getFilename());
            }
            $this->line('Jalankan dengan --delete untuk menghapus berkas tersebut.');

            return self::SUCCESS;
        }

        foreach ($candidates as $file) {
            File::delete($file->getPathname());
        }

        $this->info('Berhasil menghapus '.count($candidates)." berkas gambar yatim ({$sizeKb} KB).");

        return self::SUCCESS;
    }

    /**
     * @return array<string, true>
     */
    protected function collectUsedFilenames(): array
    {
        $used = [];
        $pattern = '#/images/posts/([a-zA-Z0-9._-]+)#';

        Post::query()->select(['featured_image', 'body'])->chunk(200, function ($posts) use (&$used, $pattern): void {
            foreach ($posts as $post) {
                if (is_string($post->featured_image) && str_starts_with($post->featured_image, '/images/posts/')) {
                    $used[basename($post->featured_image)] = true;
                }
                if (is_string($post->body) && preg_match_all($pattern, $post->body, $matches)) {
                    foreach ($matches[1] as $name) {
                        $used[$name] = true;
                    }
                }
            }
        });

        Page::query()->select(['body'])->chunk(200, function ($pages) use (&$used, $pattern): void {
            foreach ($pages as $page) {
                if (is_string($page->body) && preg_match_all($pattern, $page->body, $matches)) {
                    foreach ($matches[1] as $name) {
                        $used[$name] = true;
                    }
                }
            }
        });

        return $used;
    }
}
