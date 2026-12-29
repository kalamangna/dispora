<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SimompoClient
{
    protected string $baseUrl;

    protected string $apiKey;

    protected int $cacheTtl;

    protected int $timeout;

    protected bool $connectionFailed = false;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.simompo.base_url', 'https://simompo.sinjaikab.go.id/api/v1'), '/');
        $this->apiKey = trim((string) config('services.simompo.api_key', ''));
        $this->cacheTtl = max(0, (int) config('services.simompo.cache_ttl', 300));
        $this->timeout = max(1, (int) config('services.simompo.timeout', 10));
    }

    public function statistics(?int $year = null): array
    {
        return $this->fetch('/statistik', $year ? ['tahun' => $year] : []);
    }

    public function padRecap(?int $year = null): array
    {
        return $this->fetch('/pad/rekap', $year ? ['tahun' => $year] : []);
    }

    public function padByFacility(?int $year = null): array
    {
        return $this->fetch('/pad/per-fasilitas', $year ? ['tahun' => $year] : []);
    }

    public function padByCategory(?int $year = null): array
    {
        return $this->fetch('/pad/per-kategori', $year ? ['tahun' => $year] : []);
    }

    public function padByMethod(?int $year = null): array
    {
        return $this->fetch('/pad/per-metode', $year ? ['tahun' => $year] : []);
    }

    public function personnelByRole(): array
    {
        return $this->fetch('/personil/per-peran');
    }

    public function clubsBySport(): array
    {
        return $this->fetch('/klub/per-cabor');
    }

    public function sports(): array
    {
        return $this->fetch('/cabor');
    }

    public function youthStatistics(): array
    {
        return $this->fetch('/okp/statistik');
    }

    public function achievementRecap(): array
    {
        return $this->fetch('/prestasi/rekap');
    }

    public function facilities(): array
    {
        return $this->fetch('/fasilitas');
    }

    public function athletes(array $filters = []): array
    {
        return $this->normalizeAthleteResult(
            $this->fetch('/atlet', $this->sanitizeDirectoryFilters($filters))
        );
    }

    public function coaches(array $filters = []): array
    {
        return $this->normalizeOfficialResult(
            $this->fetch('/pelatih', $this->sanitizeDirectoryFilters($filters))
        );
    }

    public function referees(array $filters = []): array
    {
        return $this->normalizeOfficialResult(
            $this->fetch('/wasit', $this->sanitizeDirectoryFilters($filters))
        );
    }

    protected function fetch(string $endpoint, array $query = []): array
    {
        if ($this->apiKey === '') {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'missing_key',
            ];
        }

        ksort($query);
        $cacheKey = 'simompo:'.md5($endpoint.'?'.http_build_query($query));

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        if ($this->connectionFailed) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'connection_error',
            ];
        }

        try {
            $response = Http::baseUrl($this->baseUrl)
                ->withHeaders(['X-API-Key' => $this->apiKey])
                ->acceptJson()
                ->connectTimeout(min(3, $this->timeout))
                ->timeout($this->timeout)
                ->get($endpoint, $query);
        } catch (ConnectionException) {
            $this->connectionFailed = true;

            return [
                'ok' => false,
                'data' => null,
                'error' => 'connection_error',
            ];
        }

        if ($response->status() === 401) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'unauthorized',
            ];
        }

        if ($response->status() === 429) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'rate_limited',
            ];
        }

        if (! $response->successful()) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'http_error',
            ];
        }

        $payload = $response->json();
        if (! is_array($payload) || ($payload['status'] ?? false) !== true) {
            return [
                'ok' => false,
                'data' => null,
                'error' => 'invalid_payload',
            ];
        }

        $result = [
            'ok' => true,
            'data' => is_array($payload['data'] ?? null) ? $payload['data'] : [],
            'error' => null,
        ];

        // Hanya cache respons sukses agar error sementara tidak menempel selama TTL.
        if ($this->cacheTtl > 0) {
            Cache::put($cacheKey, $result, $this->cacheTtl);
        }

        return $result;
    }

    protected function sanitizeDirectoryFilters(array $filters): array
    {
        $query = [];

        $sportId = isset($filters['id_cabor']) ? (int) $filters['id_cabor'] : 0;
        if ($sportId > 0) {
            $query['id_cabor'] = $sportId;
        }

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $query['q'] = mb_substr($search, 0, 100);
        }

        $gender = strtoupper(trim((string) ($filters['jk'] ?? '')));
        if (in_array($gender, ['L', 'P'], true)) {
            $query['jk'] = $gender;
        }

        $page = max(1, (int) ($filters['page'] ?? 1));
        $query['page'] = $page;

        $perPage = (int) ($filters['per_page'] ?? 12);
        $query['per_page'] = min(50, max(1, $perPage));

        return $query;
    }

    protected function normalizeAthleteResult(array $result): array
    {
        if (! $result['ok'] || ! is_array($result['data']['items'] ?? null)) {
            return $result;
        }

        $result['data']['items'] = array_map(function (array $item): array {
            $item['foto_url'] = $this->sanitizeImageUrl($item['foto_url'] ?? null);

            return $item;
        }, $result['data']['items']);

        return $result;
    }

    protected function normalizeOfficialResult(array $result): array
    {
        if (! $result['ok'] || ! is_array($result['data']['items'] ?? null)) {
            return $result;
        }

        $result['data']['items'] = array_map(function (array $item): array {
            $item['foto_url'] = $this->sanitizeImageUrl($item['foto_url'] ?? null);

            if (! is_array($item['lisensi'] ?? null)) {
                return $item;
            }

            $item['lisensi'] = array_map(function (array $license): array {
                $issuer = trim((string) ($license['lembaga_penerbit'] ?? ''));
                $year = isset($license['tahun_terbit']) ? (int) $license['tahun_terbit'] : 0;

                $license['lembaga_penerbit'] = $issuer !== '' ? $issuer : null;
                $license['tahun_terbit'] = $year > 0 ? $year : null;

                return $license;
            }, $item['lisensi']);

            return $item;
        }, $result['data']['items']);

        return $result;
    }

    protected function sanitizeImageUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        $parts = parse_url($trimmed);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        $allowedHost = strtolower((string) (parse_url($this->baseUrl, PHP_URL_HOST) ?? ''));

        if ($scheme !== 'https' || $host === '' || $host !== $allowedHost) {
            return null;
        }

        return $trimmed;
    }
}
