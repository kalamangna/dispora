<?php

namespace App\Http\Controllers;

use App\Services\SimompoClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SportsDirectoryController extends Controller
{
    public function index(Request $request, SimompoClient $simompo): View
    {
        $result = $simompo->sports();
        $rows = $result['ok'] ? ($result['data']['rows'] ?? []) : [];

        $parentFilter = strtoupper(trim((string) $request->query('induk', '')));
        if (! in_array($parentFilter, ['KONI', 'NPCI'], true)) {
            $parentFilter = '';
        }

        $search = trim((string) $request->query('q', ''));

        $summary = [
            'total' => count($rows),
            'koni' => 0,
            'npci' => 0,
            'clubs' => 0,
            'athletes' => 0,
            'coaches' => 0,
            'referees' => 0,
        ];

        foreach ($rows as $row) {
            $parent = strtoupper((string) ($row['kategori_induk'] ?? ''));
            if ($parent === 'KONI') {
                $summary['koni']++;
            }
            if ($parent === 'NPCI') {
                $summary['npci']++;
            }
            $summary['clubs'] += (int) ($row['jumlah_klub'] ?? 0);
            $summary['athletes'] += (int) ($row['jumlah_atlet'] ?? 0);
            $summary['coaches'] += (int) ($row['jumlah_pelatih'] ?? 0);
            $summary['referees'] += (int) ($row['jumlah_wasit'] ?? 0);
        }

        $filtered = array_values(array_filter($rows, function (array $row) use ($parentFilter, $search): bool {
            if ($parentFilter !== '' && strtoupper((string) ($row['kategori_induk'] ?? '')) !== $parentFilter) {
                return false;
            }

            if ($search !== '' && mb_stripos((string) ($row['nama_cabor'] ?? ''), $search) === false) {
                return false;
            }

            return true;
        }));

        usort($filtered, fn (array $a, array $b): int => ($b['jumlah_atlet'] ?? 0) <=> ($a['jumlah_atlet'] ?? 0) ?: strcmp((string) ($a['nama_cabor'] ?? ''), (string) ($b['nama_cabor'] ?? '')));

        return view('portal.sports', [
            'sports' => $filtered,
            'summary' => $summary,
            'parentFilter' => $parentFilter,
            'search' => $search,
            'apiStatus' => $result['ok'],
            'apiError' => $result['error'],
        ]);
    }
}
