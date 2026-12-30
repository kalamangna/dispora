<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoachingController extends Controller
{
    public function index(Request $request, SimompoClient $simompo): View
    {
        $role = strtolower(trim((string) $request->query('peran', 'pelatih')));
        if (! in_array($role, ['pelatih', 'wasit'], true)) {
            $role = 'pelatih';
        }

        $sportId = max(0, (int) $request->query('id_cabor', 0));
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $gender = strtoupper(trim((string) $request->query('jk', '')));
        if (! in_array($gender, ['L', 'P'], true)) {
            $gender = '';
        }
        $page = max(1, (int) $request->query('page', 1));

        $filters = [
            'id_cabor' => $sportId ?: null,
            'q' => $search,
            'jk' => $gender,
            'page' => $page,
            'per_page' => 12,
        ];

        $result = $role === 'wasit'
            ? $simompo->referees($filters)
            : $simompo->coaches($filters);

        $sportsResult = $simompo->sports();
        $sports = $sportsResult['ok'] ? ($sportsResult['data']['rows'] ?? []) : [];
        usort($sports, fn (array $a, array $b): int => strcmp((string) ($a['nama_cabor'] ?? ''), (string) ($b['nama_cabor'] ?? '')));

        $trainingCenters = [
            [
                'title' => 'Cabang Olahraga Dayung',
                'location' => 'Porprov XVIII Sulsel 2026',
                'description' => 'Pembinaan atlet perahu naga dan dayung yang menyumbang dua emas dan tiga perak.',
                'image' => asset('images/dayung-porprov-2026.webp'),
                'alt' => 'Tim dayung perahu naga Kabupaten Sinjai berlomba pada Porprov XVIII Sulsel 2026',
                'width' => 1280,
                'height' => 854,
                'position' => 'object-center',
            ],
            [
                'title' => 'Atletik & Prestasi Daerah',
                'location' => 'Porprov XVIII Sulsel 2026',
                'description' => 'Atlet putri Nurfaidah meraih dua medali emas atletik pada Porprov XVIII Sulsel 2026.',
                'image' => asset('images/atletik-porprov-2026.webp'),
                'alt' => 'Atlet atletik Sinjai Nurfaidah mengangkat medali emas Porprov XVIII Sulsel 2026',
                'width' => 1280,
                'height' => 1008,
                'position' => 'object-top',
            ],
            [
                'title' => 'Kompetisi & Pembinaan Futsal',
                'location' => 'GOR H. Sabirin Yahya, Sinjai',
                'description' => 'Turnamen pelajar HAORNAS 2026 dengan pendampingan pelatih dan wasit berlisensi.',
                'image' => asset('images/futsal-haornas-2026.webp'),
                'alt' => 'Tendangan pembukaan turnamen futsal pelajar HAORNAS 2026 di GOR H. Sabirin Yahya Sinjai',
                'width' => 1280,
                'height' => 972,
                'position' => 'object-top',
            ],
        ];

        return view('portal.coaching', [
            'role' => $role,
            'officials' => $result['ok'] ? ($result['data']['items'] ?? []) : [],
            'pagination' => $result['ok'] ? ($result['data']['pagination'] ?? []) : [],
            'sports' => $sports,
            'trainingCenters' => $trainingCenters,
            'filters' => [
                'peran' => $role,
                'id_cabor' => $sportId,
                'q' => $search,
                'jk' => $gender,
            ],
            'apiStatus' => $result['ok'],
            'apiError' => $result['error'],
        ]);
    }
}
