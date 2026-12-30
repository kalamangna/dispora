<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PpidDocument;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PpidController extends Controller
{
    public function index(Request $request): View
    {
        $category = (string) $request->query('kategori', '');
        if (! array_key_exists($category, PpidDocument::CATEGORIES)) {
            $category = '';
        }

        $yearRaw = (string) $request->query('tahun', '');
        $year = ctype_digit($yearRaw) ? (int) $yearRaw : null;

        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $rawCounts = PpidDocument::query()
            ->published()
            ->selectRaw('category, COUNT(*) as aggregate')
            ->groupBy('category')
            ->pluck('aggregate', 'category');

        $categoryCounts = [];
        foreach (array_keys(PpidDocument::CATEGORIES) as $key) {
            $categoryCounts[$key] = (int) ($rawCounts[$key] ?? 0);
        }

        $years = PpidDocument::query()
            ->published()
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $documents = PpidDocument::query()
            ->published()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($year !== null, fn ($query) => $query->where('year', $year))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->where('title', 'like', $like)
                        ->orWhere('document_number', 'like', $like)
                        ->orWhere('responsible_unit', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->orderByDesc('year')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $archivePages = Page::query()
            ->where('group', 'dokumen')
            ->orderByDesc('updated_at_source')
            ->get();

        return view('portal.ppid', [
            'documents' => $documents,
            'categoryCounts' => $categoryCounts,
            'categories' => PpidDocument::CATEGORIES,
            'categoryDescriptions' => PpidDocument::CATEGORY_DESCRIPTIONS,
            'categoryRules' => PpidDocument::CATEGORY_RULES,
            'years' => $years,
            'activeCategory' => $category,
            'activeYear' => $year,
            'search' => $search,
            'archivePages' => $archivePages,
            'settings' => SiteSetting::allCached(),
        ]);
    }
}
