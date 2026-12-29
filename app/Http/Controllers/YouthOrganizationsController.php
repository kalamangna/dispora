<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\View\View;

class YouthOrganizationsController extends Controller
{
    public function index(SimompoClient $simompo): View
    {
        $youthResult = $simompo->youthStatistics();
        $personnelResult = $simompo->personnelByRole();

        $data = $youthResult['ok'] ? ($youthResult['data'] ?? []) : [];

        $memberCount = 0;
        if ($personnelResult['ok']) {
            foreach ($personnelResult['data']['rows'] ?? [] as $row) {
                if (($row['peran'] ?? '') === 'Anggota OKP') {
                    $memberCount = (int) ($row['jumlah'] ?? 0);
                    break;
                }
            }
        }

        $activityChart = null;
        if (! empty($data['kegiatan_per_tahun']['labels'])) {
            $series = $data['kegiatan_per_tahun']['series'][0] ?? ['name' => 'Jumlah Kegiatan', 'data' => []];
            $activityChart = [
                'type' => 'bar',
                'labels' => $data['kegiatan_per_tahun']['labels'],
                'datasets' => [
                    [
                        'label' => $series['name'] ?? 'Jumlah Kegiatan',
                        'data' => $series['data'] ?? [],
                        'backgroundColor' => '#1D7659',
                    ],
                ],
            ];
        }

        $programs = [
            [
                'badge' => 'KEPEMIMPINAN',
                'title' => 'Seleksi Pemuda Pelopor Kabupaten Sinjai',
                'description' => 'Pembinaan inovasi pemuda di bidang pendidikan, sosial budaya, pangan, serta pengelolaan sumber daya alam.',
            ],
            [
                'badge' => 'KEWIRAUSAHAAN',
                'title' => 'Inkubasi Wirausaha Pemuda Kreatif',
                'description' => 'Pendampingan model usaha, legalitas dasar, dan jejaring pemasaran bagi rintisan usaha pemuda lintas kecamatan.',
            ],
            [
                'badge' => 'KADERISASI',
                'title' => 'Pembinaan Paskibraka & Duta Pemuda',
                'description' => 'Penguatan wawasan kebangsaan, kedisiplinan, dan representasi pemuda daerah pada kegiatan tingkat provinsi.',
            ],
        ];

        return view('portal.youth', [
            'totalOkp' => (int) ($data['total_okp'] ?? 0),
            'totalActivities' => (int) ($data['total_kegiatan'] ?? 0),
            'memberCount' => $memberCount,
            'byType' => $data['per_jenis']['rows'] ?? [],
            'activitiesByYear' => $data['kegiatan_per_tahun']['rows'] ?? [],
            'activityChart' => $activityChart,
            'programs' => $programs,
            'apiStatus' => $youthResult['ok'],
            'apiError' => $youthResult['error'],
        ]);
    }
}
