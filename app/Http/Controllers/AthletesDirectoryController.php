<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AthletesDirectoryController extends Controller
{
    public function index(Request $request, SimompoClient $simompo): View
    {
        $sportId = max(0, (int) $request->query('id_cabor', 0));
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $gender = strtoupper(trim((string) $request->query('jk', '')));
        if (! in_array($gender, ['L', 'P'], true)) {
            $gender = '';
        }
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(50, max(6, (int) $request->query('per_page', 12)));

        $athletesResult = $simompo->athletes([
            'id_cabor' => $sportId ?: null,
            'q' => $search,
            'jk' => $gender,
            'page' => $page,
            'per_page' => $perPage,
        ]);

        $sportsResult = $simompo->sports();
        $statsResult = $simompo->statistics();

        $sports = $sportsResult['ok'] ? ($sportsResult['data']['rows'] ?? []) : [];
        usort($sports, fn (array $a, array $b): int => strcmp((string) ($a['nama_cabor'] ?? ''), (string) ($b['nama_cabor'] ?? '')));

        $items = $athletesResult['ok'] ? ($athletesResult['data']['items'] ?? []) : [];
        $pagination = $athletesResult['ok'] ? ($athletesResult['data']['pagination'] ?? []) : [];
        $uniqueAthletes = $statsResult['ok'] ? ($statsResult['data']['olahraga']['total_atlet'] ?? null) : null;

        return view('portal.athletes', [
            'athletes' => $items,
            'pagination' => $pagination,
            'sports' => $sports,
            'uniqueAthletes' => $uniqueAthletes,
            'filters' => [
                'id_cabor' => $sportId,
                'q' => $search,
                'jk' => $gender,
                'per_page' => $perPage,
            ],
            'apiStatus' => $athletesResult['ok'],
            'apiError' => $athletesResult['error'],
        ]);
    }
}
