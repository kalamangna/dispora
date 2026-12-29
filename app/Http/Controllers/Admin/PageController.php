<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    /** @var array<string, string> */
    protected const GROUPS = [
        'profil' => 'Profil',
        'dokumen' => 'Dokumen',
        'arsip' => 'Arsip',
    ];

    public function index(Request $request): View
    {
        $group = (string) $request->query('group', '');
        if (! array_key_exists($group, self::GROUPS)) {
            $group = '';
        }

        $pages = Page::query()
            ->when($group !== '', fn ($query) => $query->where('group', $group))
            ->orderBy('group')
            ->orderBy('title')
            ->get();

        return view('admin.pages.index', [
            'pages' => $pages,
            'groups' => self::GROUPS,
            'activeGroup' => $group,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['group' => 'profil']),
            'groups' => self::GROUPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);

        Page::create([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['slug'] ?? null, $data['title']),
            'group' => $data['group'],
            'body' => HtmlSanitizer::clean($data['body']),
            'updated_at_source' => now(),
        ]);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
            'groups' => self::GROUPS,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request, $page);

        $page->update([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['slug'] ?? null, $data['title'], $page),
            'group' => $data['group'],
            'body' => HtmlSanitizer::clean($data['body']),
            'updated_at_source' => now(),
        ]);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatePage(Request $request, ?Page $page = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('pages', 'slug')->ignore($page?->id),
            ],
            'group' => ['required', 'string', Rule::in(array_keys(self::GROUPS))],
            'body' => ['required', 'string'],
        ], [
            'title.required' => 'Judul halaman wajib diisi.',
            'slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug sudah digunakan halaman lain.',
            'group.in' => 'Kelompok halaman tidak valid.',
            'body.required' => 'Isi halaman wajib diisi.',
        ]);
    }

    protected function resolveSlug(?string $slug, string $title, ?Page $ignore = null): string
    {
        $explicit = trim((string) $slug);
        if ($explicit !== '') {
            return $explicit;
        }

        $base = Str::slug($title);
        if ($base === '') {
            $base = 'halaman';
        }

        $candidate = $base;
        $counter = 2;

        while (
            Page::query()
                ->where('slug', $candidate)
                ->when($ignore !== null, fn ($query) => $query->where('id', '!=', $ignore->id))
                ->exists()
        ) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }
}
