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
                'badge' => 'PRIORITAS AIR',
                'title' => 'TC Dayung Muara Tangka',
                'location' => 'Muara Sungai Tangka, Kelurahan Lappa',
                'description' => 'Pemusatan latihan cabang dayung dengan pemantauan daya tahan, teknik kayuh, serta evaluasi catatan waktu berkala.',
                'image' => asset('images/dayung-muara-tangka.jpg'),
                'width' => 960,
                'height' => 717,
            ],
            [
                'badge' => 'ATLETIK & FISIK',
                'title' => 'TC Stadion H. Andi Bintang',
                'location' => 'Jl. Stadion Mini, Sinjai Utara',
                'description' => 'Program penguatan fisik dasar, kelincahan, dan simulasi lintasan bagi kontingen atletik serta cabor permainan.',
                'image' => asset('images/hero-atletik.jpg'),
                'width' => 1200,
                'height' => 670,
            ],
            [
                'badge' => 'BELA DIRI',
                'title' => 'TC Terpadu Pencak Silat & Bela Diri',
                'location' => 'GOR & Gedung Pemuda Sinjai',
                'description' => 'Pembinaan taktik tanding dan jurus terstandar dengan pendampingan pelatih serta wasit berlisensi daerah.',
                'image' => asset('images/futsal-gor-sinjai.jpg'),
                'width' => 960,
                'height' => 717,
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
