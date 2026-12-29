<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilitiesController extends Controller
{
    public function index(Request $request, SimompoClient $simompo): View
    {
        $year = (int) now()->year;
        $selectedCategory = strtoupper(trim((string) $request->query('kategori', '')));

        $facilitiesResult = $simompo->facilities();
        $padRecapResult = $simompo->padRecap($year);
        $padFacilityResult = $simompo->padByFacility($year);
        $padCategoryResult = $simompo->padByCategory($year);
        $padMethodResult = $simompo->padByMethod($year);

        $categories = [];
        if ($facilitiesResult['ok']) {
            $categories = $facilitiesResult['data']['kategori'] ?? $facilitiesResult['data']['rows'] ?? [];
        }

        $validCategoryCodes = array_map(fn (array $cat): string => strtoupper((string) ($cat['kode_kategori'] ?? '')), $categories);
        if ($selectedCategory !== '' && ! in_array($selectedCategory, $validCategoryCodes, true)) {
            $selectedCategory = '';
        }

        $filteredLocations = [];
        $totalLocations = 0;

        foreach ($categories as $category) {
            $code = strtoupper((string) ($category['kode_kategori'] ?? ''));
            $locations = $category['lokasi'] ?? [];
            $totalLocations += count($locations);

            if ($selectedCategory !== '' && $code !== $selectedCategory) {
                continue;
            }

            foreach ($locations as $location) {
                $filteredLocations[] = [
                    'kode_kategori' => $code,
                    'nama_kategori' => $category['nama_kategori'] ?? '-',
                    'nama_lokasi' => $location['nama_lokasi'] ?? '-',
                    'alamat_lokasi' => $location['alamat_lokasi'] ?? '-',
                    'latitude' => $location['latitude'] ?? null,
                    'longitude' => $location['longitude'] ?? null,
                    'tarif' => is_array($location['tarif'] ?? null) ? $location['tarif'] : [],
                ];
            }
        }

        $monthlyChart = null;
        if ($padRecapResult['ok'] && ! empty($padRecapResult['data']['labels'])) {
            $series = $padRecapResult['data']['series'][0] ?? ['name' => 'Total PAD (Rp)', 'data' => []];
            $monthlyChart = [
                'type' => 'bar',
                'currency' => true,
                'labels' => $padRecapResult['data']['labels'],
                'datasets' => [
                    [
                        'label' => $series['name'] ?? 'Total PAD (Rp)',
                        'data' => $series['data'] ?? [],
                        'backgroundColor' => '#101F3C',
                    ],
                ],
            ];
        }

        $facilityChart = null;
        if ($padFacilityResult['ok'] && ! empty($padFacilityResult['data']['labels'])) {
            $series = $padFacilityResult['data']['series'][0] ?? ['name' => 'Total PAD (Rp)', 'data' => []];
            $facilityChart = [
                'type' => 'bar',
                'indexAxis' => 'y',
                'currency' => true,
                'labels' => $padFacilityResult['data']['labels'],
                'datasets' => [
                    [
                        'label' => $series['name'] ?? 'Total PAD (Rp)',
                        'data' => $series['data'] ?? [],
                        'backgroundColor' => '#F05A28',
                    ],
                ],
            ];
        }

        $totalPad = 0;
        $totalTransactions = 0;
        if ($padRecapResult['ok']) {
            foreach ($padRecapResult['data']['rows'] ?? [] as $row) {
                $totalPad += (int) ($row['total_rp'] ?? 0);
                $totalTransactions += (int) ($row['jumlah_transaksi'] ?? 0);
            }
        }

        return view('portal.facilities', [
            'year' => $year,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'locations' => $filteredLocations,
            'totalLocations' => $totalLocations,
            'totalPad' => $totalPad,
            'totalTransactions' => $totalTransactions,
            'monthlyChart' => $monthlyChart,
            'facilityChart' => $facilityChart,
            'padByCategory' => $padCategoryResult['ok'] ? ($padCategoryResult['data']['rows'] ?? []) : [],
            'padByMethod' => $padMethodResult['ok'] ? ($padMethodResult['data']['rows'] ?? []) : [],
            'apiStatus' => $facilitiesResult['ok'],
            'apiError' => $facilitiesResult['error'] ?? $padRecapResult['error'],
        ]);
    }
}
