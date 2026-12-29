<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\SimompoClient;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function home(SimompoClient $simompo): View
    {
        $year = (int) now()->year;
        $statsResult = $simompo->statistics($year);
        $sportsResult = $simompo->sports();
        $facilitiesResult = $simompo->facilities();
        $padResult = $simompo->padRecap($year);

        $topSports = [];
        if ($sportsResult['ok']) {
            $rows = $sportsResult['data']['rows'] ?? [];
            usort($rows, fn (array $a, array $b): int => ($b['jumlah_atlet'] ?? 0) <=> ($a['jumlah_atlet'] ?? 0));
            $topSports = array_slice($rows, 0, 6);
        }

        $previewFacilities = [];
        if ($facilitiesResult['ok']) {
            foreach ($facilitiesResult['data']['kategori'] ?? $facilitiesResult['data']['rows'] ?? [] as $category) {
                $locations = $category['lokasi'] ?? [];
                foreach ($locations as $location) {
                    $previewFacilities[] = [
                        'nama_lokasi' => $location['nama_lokasi'] ?? '-',
                        'alamat_lokasi' => $location['alamat_lokasi'] ?? '-',
                        'nama_kategori' => $category['nama_kategori'] ?? '-',
                        'tarif_count' => is_array($location['tarif'] ?? null) ? count($location['tarif']) : 0,
                    ];
                }
            }
            $previewFacilities = array_slice($previewFacilities, 0, 4);
        }

        $padChart = null;
        if ($padResult['ok'] && ! empty($padResult['data']['labels'])) {
            $padSeries = $padResult['data']['series'][0] ?? ['name' => 'Total PAD (Rp)', 'data' => []];
            $padChart = [
                'type' => 'bar',
                'currency' => true,
                'labels' => $padResult['data']['labels'],
                'datasets' => [
                    [
                        'label' => $padSeries['name'] ?? 'Total PAD (Rp)',
                        'data' => $padSeries['data'] ?? [],
                        'backgroundColor' => '#101F3C',
                    ],
                ],
            ];
        }

        $latestPosts = Post::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $apiError = $statsResult['error'] ?? $sportsResult['error'] ?? $facilitiesResult['error'] ?? $padResult['error'];

        return view('portal.home', [
            'year' => $year,
            'stats' => $statsResult['data'],
            'topSports' => $topSports,
            'previewFacilities' => $previewFacilities,
            'padChart' => $padChart,
            'latestPosts' => $latestPosts,
            'apiStatus' => $statsResult['ok'],
            'apiError' => $apiError,
        ]);
    }
}
