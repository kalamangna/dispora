<?php

namespace App\Http\Controllers;

use App\Models\InformationRequest;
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

        $serviceSummary = $this->buildServiceSummary();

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
            'serviceSummary' => $serviceSummary,
            'settings' => SiteSetting::allCached(),
        ]);
    }

    /**
     * Rekap agregat layanan informasi publik per tahun tanpa memuat data pribadi pemohon.
     *
     * @return array<int, array{year: int, total: int, open: int, completed: int, rejected: int, objections: int}>
     */
    protected function buildServiceSummary(): array
    {
        $rows = InformationRequest::query()
            ->get(['created_at', 'status', 'objection_ticket']);

        $grouped = [];
        foreach ($rows as $row) {
            $rowYear = $row->created_at?->year ?? now()->year;
            $grouped[$rowYear] ??= [
                'year' => $rowYear,
                'total' => 0,
                'open' => 0,
                'completed' => 0,
                'rejected' => 0,
                'objections' => 0,
            ];

            $grouped[$rowYear]['total']++;
            if (in_array($row->status, [InformationRequest::STATUS_SUBMITTED, InformationRequest::STATUS_PROCESSING], true)) {
                $grouped[$rowYear]['open']++;
            } elseif ($row->status === InformationRequest::STATUS_COMPLETED) {
                $grouped[$rowYear]['completed']++;
            } elseif ($row->status === InformationRequest::STATUS_REJECTED) {
                $grouped[$rowYear]['rejected']++;
            }

            if ($row->objection_ticket !== null && $row->objection_ticket !== '') {
                $grouped[$rowYear]['objections']++;
            }
        }

        krsort($grouped);

        return array_values($grouped);
    }
}
