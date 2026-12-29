<?php

namespace Tests\Unit;

use App\Services\SimompoClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SimompoClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config()->set('services.simompo.base_url', 'https://simompo.test/api/v1');
        config()->set('services.simompo.api_key', 'test-key');
        config()->set('services.simompo.cache_ttl', 300);
        config()->set('services.simompo.timeout', 5);
    }

    public function test_returns_missing_key_without_http_request(): void
    {
        config()->set('services.simompo.api_key', '');
        Http::fake();

        $result = (new SimompoClient)->statistics(2026);

        $this->assertFalse($result['ok']);
        $this->assertSame('missing_key', $result['error']);
        Http::assertNothingSent();
    }

    public function test_caches_successful_response(): void
    {
        Http::fake([
            'simompo.test/api/v1/statistik*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => ['olahraga' => ['total_cabor' => 36]],
            ], 200),
        ]);

        $client = new SimompoClient;
        $first = $client->statistics(2026);
        $second = $client->statistics(2026);

        $this->assertTrue($first['ok']);
        $this->assertSame(36, $second['data']['olahraga']['total_cabor']);
        Http::assertSentCount(1);
    }

    public function test_does_not_cache_error_responses(): void
    {
        Http::fakeSequence('simompo.test/api/v1/statistik*')
            ->push(['status' => false], 500)
            ->push(['status' => false], 429)
            ->push([
                'status' => true,
                'message' => 'OK',
                'data' => ['olahraga' => ['total_cabor' => 36]],
            ], 200);

        $client = new SimompoClient;

        $first = $client->statistics(2026);
        $second = $client->statistics(2026);
        $third = $client->statistics(2026);

        $this->assertSame('http_error', $first['error']);
        $this->assertSame('rate_limited', $second['error']);
        $this->assertTrue($third['ok']);
        Http::assertSentCount(3);
    }

    public function test_sanitizes_athlete_directory_filters(): void
    {
        Http::fake([
            'simompo.test/api/v1/atlet*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => ['items' => [], 'pagination' => ['page' => 1, 'per_page' => 50, 'total' => 0, 'total_pages' => 1]],
            ], 200),
        ]);

        $client = new SimompoClient;
        $client->athletes([
            'id_cabor' => -5,
            'q' => '  Andi  ',
            'jk' => 'X',
            'page' => 0,
            'per_page' => 999,
        ]);

        Http::assertSent(function ($request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return $request->hasHeader('X-API-Key', 'test-key')
                && ! isset($query['id_cabor'])
                && ($query['q'] ?? null) === 'Andi'
                && ! isset($query['jk'])
                && ($query['page'] ?? null) === '1'
                && ($query['per_page'] ?? null) === '50';
        });
    }

    public function test_normalizes_official_license_fields(): void
    {
        Http::fake([
            'simompo.test/api/v1/wasit*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'items' => [
                        [
                            'id_personil' => 1235,
                            'nama_lengkap' => 'Wasit Contoh',
                            'lisensi' => [
                                [
                                    'jenis_lisensi' => 'Wasit',
                                    'nama_lisensi' => 'Lisensi A',
                                    'tingkat' => 'Nasional',
                                    'lembaga_penerbit' => 'Ikatan Motor Indonesia   ',
                                    'tahun_terbit' => 0,
                                    'status_berlaku' => 'Kedaluwarsa',
                                ],
                                [
                                    'jenis_lisensi' => 'Wasit',
                                    'nama_lisensi' => 'Lisensi B',
                                    'tingkat' => 'Provinsi',
                                    'lembaga_penerbit' => '   ',
                                    'tahun_terbit' => 2024,
                                    'status_berlaku' => 'Berlaku',
                                ],
                            ],
                        ],
                    ],
                    'pagination' => ['page' => 1, 'per_page' => 12, 'total' => 1, 'total_pages' => 1],
                ],
            ], 200),
        ]);

        $result = (new SimompoClient)->referees();

        $licenses = $result['data']['items'][0]['lisensi'];
        $this->assertSame('Ikatan Motor Indonesia', $licenses[0]['lembaga_penerbit']);
        $this->assertNull($licenses[0]['tahun_terbit']);
        $this->assertNull($licenses[1]['lembaga_penerbit']);
        $this->assertSame(2024, $licenses[1]['tahun_terbit']);
    }

    public function test_sanitizes_external_image_urls(): void
    {
        Http::fake([
            'simompo.test/api/v1/atlet*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'items' => [
                        ['id_personil' => 1, 'nama_lengkap' => 'Aman', 'foto_url' => 'https://simompo.test/uploads/a.webp'],
                        ['id_personil' => 2, 'nama_lengkap' => 'Http', 'foto_url' => 'http://simompo.test/uploads/b.webp'],
                        ['id_personil' => 3, 'nama_lengkap' => 'Asing', 'foto_url' => 'https://evil.example/x.png'],
                        ['id_personil' => 4, 'nama_lengkap' => 'Skema', 'foto_url' => 'javascript:alert(1)'],
                    ],
                    'pagination' => ['page' => 1, 'per_page' => 12, 'total' => 4, 'total_pages' => 1],
                ],
            ], 200),
        ]);

        $items = (new SimompoClient)->athletes()['data']['items'];

        $this->assertSame('https://simompo.test/uploads/a.webp', $items[0]['foto_url']);
        $this->assertNull($items[1]['foto_url']);
        $this->assertNull($items[2]['foto_url']);
        $this->assertNull($items[3]['foto_url']);
    }
}
