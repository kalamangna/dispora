<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    protected const IMAGE_DIR = 'images/posts';

    public function index(Request $request): View
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $posts = Post::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->where('title', 'like', $like)
                        ->orWhere('slug', 'like', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $cleanBody = HtmlSanitizer::clean($data['body']);

        $featuredImage = null;
        if ($request->hasFile('featured_image')) {
            $featuredImage = $this->storeImage($request->file('featured_image'));
        }

        $post = Post::create([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['title']),
            'excerpt' => HtmlSanitizer::excerpt($cleanBody),
            'body' => $cleanBody,
            'featured_image' => $featuredImage,
            'published_at' => ($data['published_at'] ?? null) ?: now(),
            'updated_at_source' => now(),
        ]);

        AuditLog::record(
            AuditLog::MODULE_POSTS,
            AuditLog::ACTION_CREATED,
            "Menambahkan berita: {$post->title}",
            $post,
            $post->title,
        );

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatePost($request, $post);
        $cleanBody = HtmlSanitizer::clean($data['body']);
        $featuredImage = $post->featured_image;
        $oldImageToDelete = null;

        if ($request->hasFile('featured_image')) {
            $oldImageToDelete = $post->featured_image;
            $featuredImage = $this->storeImage($request->file('featured_image'));
        }

        $post->update([
            'title' => $data['title'],
            'excerpt' => HtmlSanitizer::excerpt($cleanBody),
            'body' => $cleanBody,
            'featured_image' => $featuredImage,
            'published_at' => ($data['published_at'] ?? null) ?: $post->published_at,
            'updated_at_source' => now(),
        ]);

        if ($oldImageToDelete !== null && $oldImageToDelete !== $featuredImage) {
            $this->deleteImageIfUnused($oldImageToDelete, $post->id);
        }

        AuditLog::record(
            AuditLog::MODULE_POSTS,
            AuditLog::ACTION_UPDATED,
            "Mengubah berita: {$post->title}",
            $post,
            $post->title,
        );

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.required' => 'Berkas gambar wajib dipilih.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        return response()->json([
            'url' => $this->storeImage($validated['image']),
        ], 201);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $image = $post->featured_image;
        $postId = $post->id;
        $postTitle = $post->title;
        $post->delete();

        if ($image !== null) {
            $this->deleteImageIfUnused($image, $postId);
        }

        AuditLog::record(
            AuditLog::MODULE_POSTS,
            AuditLog::ACTION_DELETED,
            "Menghapus berita: {$postTitle}",
            $post,
            $postTitle,
        );

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePost(Request $request, ?Post $post = null): array
    {
        $imageRequired = $post === null || empty($post->featured_image);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:100000'],
            'published_at' => ['nullable', 'date'],
            'featured_image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'body.required' => 'Isi berita wajib diisi.',
            'body.max' => 'Isi berita terlalu panjang (maksimal 100.000 karakter).',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
            'featured_image.required' => 'Gambar utama wajib diunggah.',
            'featured_image.image' => 'Berkas harus berupa gambar.',
            'featured_image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'featured_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    protected function resolveSlug(string $title): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'berita';
        }

        $candidate = $base;
        $counter = 2;

        while (Post::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    protected function storeImage(UploadedFile $file): string
    {
        $directory = public_path(self::IMAGE_DIR);
        File::ensureDirectoryExists($directory);

        $guessed = strtolower((string) $file->guessExtension());
        $extension = in_array($guessed, ['jpg', 'jpeg', 'png', 'webp'], true) ? $guessed : 'jpg';
        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        $filename = Str::uuid()->toString().'.'.$extension;
        $file->move($directory, $filename);

        return '/'.self::IMAGE_DIR.'/'.$filename;
    }

    protected function deleteImageIfUnused(string $path, int $deletedPostId): void
    {
        $prefix = '/'.self::IMAGE_DIR.'/';
        if (! str_starts_with($path, $prefix) || str_contains($path, '..')) {
            return;
        }

        $filename = basename($path);
        if ($filename === '' || $path !== $prefix.$filename) {
            return;
        }

        $likePath = '%'.$path.'%';
        $stillUsed = Post::query()
            ->where('id', '!=', $deletedPostId)
            ->where(function ($query) use ($path, $likePath): void {
                $query->where('featured_image', $path)
                    ->orWhere('body', 'like', $likePath);
            })
            ->exists();

        if (! $stillUsed) {
            $stillUsed = Page::query()
                ->where('body', 'like', $likePath)
                ->exists();
        }

        if ($stillUsed) {
            return;
        }

        $fullPath = public_path(self::IMAGE_DIR.'/'.$filename);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
