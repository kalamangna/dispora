<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\View\View;

class AchievementsController extends Controller
{
    public function index(SimompoClient $simompo): View
    {
        $result = $simompo->achievementRecap();
        $data = $result['ok'] ? ($result['data'] ?? []) : [];

        $medals = [
            'emas' => 0,
            'perak' => 0,
            'perunggu' => 0,
            'tanpa_medali' => 0,
            'total' => 0,
        ];

        foreach ($data['per_medali']['rows'] ?? [] as $row) {
            $count = (int) ($row['jumlah'] ?? 0);
            $medals['total'] += $count;
            $label = strtolower((string) ($row['medali'] ?? ''));

            if ($label === 'emas') {
                $medals['emas'] = $count;
            } elseif ($label === 'perak') {
                $medals['perak'] = $count;
            } elseif ($label === 'perunggu') {
                $medals['perunggu'] = $count;
            } else {
                $medals['tanpa_medali'] += $count;
            }
        }

        $levelChart = null;
        if (! empty($data['per_tingkat']['labels'])) {
            $levelChart = [
                'type' => 'bar',
                'labels' => $data['per_tingkat']['labels'],
                'datasets' => array_map(fn (array $series): array => [
                    'label' => $series['name'] ?? '',
                    'data' => $series['data'] ?? [],
                    'colorToken' => match ($series['name'] ?? '') {
                        'Emas' => 'gold',
                        'Perak' => 'slate',
                        'Perunggu' => 'accentDark',
                        default => 'navy',
                    },
                ], $data['per_tingkat']['series'] ?? []),
            ];
        }

        $yearChart = null;
        if (! empty($data['per_tahun']['labels'])) {
            $yearChart = [
                'type' => 'bar',
                'labels' => $data['per_tahun']['labels'],
                'datasets' => array_map(fn (array $series, int $index): array => [
                    'label' => $series['name'] ?? '',
                    'data' => $series['data'] ?? [],
                    'colorToken' => $index === 0 ? 'navy' : 'accent',
                ], $data['per_tahun']['series'] ?? [], array_keys($data['per_tahun']['series'] ?? [])),
            ];
        }

        $sportChart = null;
        if (! empty($data['per_cabor']['labels'])) {
            $sportChart = [
                'type' => 'bar',
                'indexAxis' => 'y',
                'stacked' => true,
                'showStackTotal' => true,
                'totalUnit' => 'medali',
                'labels' => $data['per_cabor']['labels'],
                'datasets' => array_values(array_filter(array_map(function (array $series): ?array {
                    if (($series['name'] ?? '') === 'Partisipasi') {
                        return null;
                    }

                    return [
                        'label' => $series['name'] ?? '',
                        'data' => $series['data'] ?? [],
                        'colorToken' => match ($series['name'] ?? '') {
                            'Emas' => 'gold',
                            'Perak' => 'slate',
                            default => 'accentDark',
                        },
                    ];
                }, $data['per_cabor']['series'] ?? []))),
            ];
        }

        return view('portal.achievements', [
            'medals' => $medals,
            'byLevel' => $data['per_tingkat']['rows'] ?? [],
            'bySport' => $data['per_cabor']['rows'] ?? [],
            'levelChart' => $levelChart,
            'yearChart' => $yearChart,
            'sportChart' => $sportChart,
            'apiStatus' => $result['ok'],
            'apiError' => $result['error'],
        ]);
    }
}
