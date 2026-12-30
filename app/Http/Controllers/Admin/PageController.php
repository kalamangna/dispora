<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()
            ->whereIn('group', ['profil', 'arsip'])
            ->orderByRaw("CASE slug
                WHEN 'visi-misi' THEN 0
                WHEN 'tugas-pokok-dan-fungsi' THEN 1
                WHEN 'struktur-organisasi' THEN 2
                WHEN 'sejarah-singkat' THEN 3
                WHEN 'maklumat-pelayanan' THEN 4
                ELSE 5
            END")
            ->orderBy('title')
            ->get();

        return view('admin.pages.index', [
            'pages' => $pages,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['group' => 'profil', 'is_published' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);

        $page = Page::create([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['title']),
            'group' => 'profil',
            'body' => HtmlSanitizer::clean($data['body']),
            'is_published' => $request->boolean('is_published'),
            'updated_at_source' => now(),
        ]);

        AuditLog::record(
            AuditLog::MODULE_PROFILES,
            AuditLog::ACTION_CREATED,
            "Menambahkan profil: {$page->title}",
            $page,
            $page->title,
        );

        return redirect()->route('admin.profiles.index')
            ->with('success', 'Profil berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request);

        $page->update([
            'title' => $data['title'],
            'group' => 'profil',
            'body' => HtmlSanitizer::clean($data['body']),
            'is_published' => $request->boolean('is_published'),
            'updated_at_source' => now(),
        ]);

        AuditLog::record(
            AuditLog::MODULE_PROFILES,
            AuditLog::ACTION_UPDATED,
            "Mengubah profil: {$page->title}",
            $page,
            $page->title,
        );

        return redirect()->route('admin.profiles.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $title = $page->title;
        $page->delete();

        AuditLog::record(
            AuditLog::MODULE_PROFILES,
            AuditLog::ACTION_DELETED,
            "Menghapus profil: {$title}",
            $page,
            $title,
        );

        return redirect()->route('admin.profiles.index')
            ->with('success', 'Profil berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePage(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:100000'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul profil wajib diisi.',
            'body.required' => 'Isi profil wajib diisi.',
            'body.max' => 'Isi profil terlalu panjang (maksimal 100.000 karakter).',
        ]);
    }

    protected function resolveSlug(string $title): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'profil';
        }

        $candidate = $base;
        $counter = 2;

        while (Page::query()->where('slug', $candidate)->exists()) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
