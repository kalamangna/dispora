<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config()->set('services.simompo.base_url', 'https://simompo.test/api/v1');
        config()->set('services.simompo.api_key', 'test-key');
        config()->set('services.simompo.cache_ttl', 0);
    }

    protected function fakeSimompoEndpoints(): void
    {
        Http::fake([
            'simompo.test/api/v1/statistik*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'tahun' => 2026,
                    'olahraga' => [
                        'total_cabor' => 36,
                        'cabor_koni' => 33,
                        'cabor_npci' => 3,
                        'total_klub' => 32,
                        'total_atlet' => 355,
                        'total_pelatih' => 31,
                        'total_wasit' => 19,
                    ],
                    'kepemudaan' => [
                        'total_okp' => 5,
                        'total_kegiatan_okp' => 5,
                    ],
                    'prestasi' => [
                        'total_partisipasi' => 136,
                        'emas' => 35,
                        'perak' => 16,
                        'perunggu' => 14,
                    ],
                    'sarana_dan_pad' => [
                        'total_kategori_fasilitas' => 7,
                        'total_lokasi_fasilitas' => 9,
                        'pad_tahun' => 2026,
                        'pad_transaksi_terverifikasi' => 180,
                        'pad_total_terverifikasi_rp' => 21061000,
                    ],
                ],
            ]),
            'simompo.test/api/v1/cabor*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'rows' => [
                        ['id_cabor' => 38, 'nama_cabor' => 'Futsal', 'kategori_induk' => 'KONI', 'jumlah_atlet' => 62, 'jumlah_pelatih' => 1, 'jumlah_wasit' => 4, 'jumlah_klub' => 0],
                        ['id_cabor' => 41, 'nama_cabor' => 'Para-Atletik', 'kategori_induk' => 'NPCI', 'jumlah_atlet' => 4, 'jumlah_pelatih' => 1, 'jumlah_wasit' => 0, 'jumlah_klub' => 0],
                    ],
                ],
            ]),
            'simompo.test/api/v1/atlet*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'items' => [
                        [
                            'id_personil' => 984,
                            'nama_lengkap' => 'A. AMIRA SALSABILA AF',
                            'jenis_kelamin' => 'P',
                            'id_cabor' => 11,
                            'nama_cabor' => 'Bola Basket',
                            'kategori_induk' => 'KONI',
                            'foto_url' => null,
                            'ringkasan_medali' => ['emas' => 1, 'perak' => 0, 'perunggu' => 0, 'total_partisipasi' => 2],
                        ],
                    ],
                    'pagination' => ['page' => 1, 'per_page' => 12, 'total' => 365, 'total_pages' => 31],
                ],
            ]),
            'simompo.test/api/v1/pelatih*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'items' => [
                        [
                            'id_personil' => 939,
                            'nama_lengkap' => 'A. ALDILLAH TAMRIN',
                            'jenis_kelamin' => 'L',
                            'nama_cabor' => 'Balap Sepeda',
                            'foto_url' => null,
                            'jumlah_penugasan' => 2,
                            'lisensi' => [
                                ['jenis_lisensi' => 'Pelatih', 'nama_lisensi' => 'Lisensi Kabupaten', 'tingkat' => 'Kabupaten', 'lembaga_penerbit' => null, 'tahun_terbit' => null, 'status_berlaku' => 'Berlaku'],
                            ],
                        ],
                    ],
                    'pagination' => ['page' => 1, 'per_page' => 12, 'total' => 31, 'total_pages' => 3],
                ],
            ]),
            'simompo.test/api/v1/wasit*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'items' => [
                        [
                            'id_personil' => 1235,
                            'nama_lengkap' => 'Abdul Wahid Latif',
                            'jenis_kelamin' => 'L',
                            'nama_cabor' => 'Balap Motor',
                            'foto_url' => null,
                            'jumlah_penugasan' => 0,
                            'lisensi' => [
                                ['jenis_lisensi' => 'Wasit', 'nama_lisensi' => 'Lisensi A', 'tingkat' => 'Nasional', 'lembaga_penerbit' => 'Ikatan Motor Indonesia ', 'tahun_terbit' => 0, 'status_berlaku' => 'Kedaluwarsa'],
                            ],
                        ],
                    ],
                    'pagination' => ['page' => 1, 'per_page' => 12, 'total' => 19, 'total_pages' => 2],
                ],
            ]),
            'simompo.test/api/v1/prestasi/rekap*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'per_medali' => ['rows' => [
                        ['medali' => 'Emas', 'jumlah' => 35],
                        ['medali' => 'Perak', 'jumlah' => 16],
                        ['medali' => 'Perunggu', 'jumlah' => 14],
                        ['medali' => 'Tanpa Medali', 'jumlah' => 71],
                    ]],
                    'per_tingkat' => [
                        'labels' => ['Kabupaten', 'Provinsi'],
                        'series' => [['name' => 'Emas', 'data' => [12, 23]]],
                        'rows' => [['tingkat' => 'Provinsi', 'jumlah_partisipasi' => 39, 'emas' => 23, 'perak' => 1, 'perunggu' => 1]],
                    ],
                    'per_tahun' => [
                        'labels' => ['2024', '2026'],
                        'series' => [['name' => 'Partisipasi', 'data' => [7, 62]]],
                        'rows' => [],
                    ],
                    'per_cabor' => [
                        'labels' => ['Menembak'],
                        'series' => [['name' => 'Emas', 'data' => [11]]],
                        'rows' => [['nama_cabor' => 'Menembak', 'jumlah_partisipasi' => 19, 'emas' => 11, 'perak' => 7, 'perunggu' => 1]],
                    ],
                ],
            ]),
            'simompo.test/api/v1/okp/statistik*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'total_okp' => 5,
                    'total_kegiatan' => 5,
                    'per_jenis' => ['rows' => [['jenis_organisasi' => 'Lokal', 'jumlah_okp' => 5]]],
                    'kegiatan_per_tahun' => [
                        'labels' => ['2025', '2026'],
                        'series' => [['name' => 'Jumlah Kegiatan', 'data' => [1, 4]]],
                        'rows' => [['tahun' => 2026, 'jumlah_kegiatan' => 4, 'label_tahun' => '2026']],
                    ],
                ],
            ]),
            'simompo.test/api/v1/personil/per-peran*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'rows' => [
                        ['peran' => 'Atlet', 'jumlah' => 355],
                        ['peran' => 'Anggota OKP', 'jumlah' => 4],
                    ],
                ],
            ]),
            'simompo.test/api/v1/fasilitas*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'rows' => [
                        [
                            'kode_kategori' => 'STADION',
                            'nama_kategori' => 'Stadion Utama',
                            'lokasi' => [
                                [
                                    'nama_lokasi' => 'Stadion H. A. Bintang',
                                    'alamat_lokasi' => 'Jl. Stadion Mini, Sinjai Utara',
                                    'latitude' => -5.1195,
                                    'longitude' => 120.2481,
                                    'tarif' => [['nama_tarif' => 'Tarif Latihan', 'nominal_tarif' => 100000, 'satuan_hitung' => 'Jam']],
                                ],
                            ],
                        ],
                        [
                            'kode_kategori' => 'LAP_TENIS',
                            'nama_kategori' => 'Lapangan Tenis',
                            'lokasi' => [
                                [
                                    'nama_lokasi' => 'Lapangan Tenis Cakkempong',
                                    'alamat_lokasi' => 'Sinjai Utara',
                                    'latitude' => -5.1254,
                                    'longitude' => 120.2531,
                                    'tarif' => [],
                                ],
                            ],
                        ],
                    ],
                    'total_kategori' => 2,
                ],
            ]),
            'simompo.test/api/v1/pad/rekap*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'labels' => ['September', 'Oktober'],
                    'series' => [['name' => 'Total PAD (Rp)', 'data' => [247000, 1823000]]],
                    'rows' => [
                        ['bulan' => 9, 'nama_bulan' => 'September', 'jumlah_transaksi' => 4, 'total_rp' => 247000],
                        ['bulan' => 10, 'nama_bulan' => 'Oktober', 'jumlah_transaksi' => 17, 'total_rp' => 1823000],
                    ],
                ],
            ]),
            'simompo.test/api/v1/pad/per-fasilitas*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'labels' => ['Lapangan Futsal H. Sabirin Yahya'],
                    'series' => [['name' => 'Total PAD (Rp)', 'data' => [13900000]]],
                    'rows' => [],
                ],
            ]),
            'simompo.test/api/v1/pad/per-kategori*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'rows' => [['nama_kategori' => 'Lapangan Futsal', 'jumlah_transaksi' => 22, 'total_rp' => 13900000]],
                ],
            ]),
            'simompo.test/api/v1/pad/per-metode*' => Http::response([
                'status' => true,
                'message' => 'OK',
                'data' => [
                    'rows' => [['metode_pembayaran' => 'QRIS', 'jumlah_transaksi' => 180, 'total_rp' => 21061000]],
                ],
            ]),
        ]);
    }

    public function test_all_portal_pages_render_successfully(): void
    {
        $this->fakeSimompoEndpoints();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Membangun Generasi Muda Tangguh dan Prestasi Olahraga Sinjai')
            ->assertSee('21.061.000')
            ->assertSee(asset('images/logo.png'), false)
            ->assertSee(asset('images/meta.png'), false)
            ->assertSee(asset('images/bupati_wakil_sinjai.png'), false)
            ->assertSee(asset('images/kadispora.jpg'), false);

        $this->get(route('sports.index'))
            ->assertOk()
            ->assertSee('Futsal')
            ->assertSee('Para-Atletik');

        $this->get(route('athletes.index'))
            ->assertOk()
            ->assertSee('A. AMIRA SALSABILA AF')
            ->assertSee('355 atlet unik')
            ->assertSee('365 entri');

        $this->get(route('achievements.index'))
            ->assertOk()
            ->assertSee('Menembak')
            ->assertSee('136');

        $this->get(route('youth.index'))
            ->assertOk()
            ->assertSee('Lokal')
            ->assertSee('Pemuda Pelopor');

        $this->get(route('coaching.index'))
            ->assertOk()
            ->assertSee('A. ALDILLAH TAMRIN')
            ->assertSee('Berlaku');

        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertSee('Stadion H. A. Bintang')
            ->assertSee('QRIS');
    }

    public function test_directory_filters_work_as_expected(): void
    {
        $this->fakeSimompoEndpoints();

        $this->get(route('sports.index', ['induk' => 'NPCI']))
            ->assertOk()
            ->assertSee('Para-Atletik')
            ->assertDontSee('>Futsal</h2>', false);

        $this->get(route('coaching.index', ['peran' => 'wasit']))
            ->assertOk()
            ->assertSee('Abdul Wahid Latif')
            ->assertSee('Kedaluwarsa');

        $this->get(route('facilities.index', ['kategori' => 'LAP_TENIS']))
            ->assertOk()
            ->assertSee('Lapangan Tenis Cakkempong')
            ->assertSee('Tarif diatur sesuai ketentuan Dispora')
            ->assertDontSee('Stadion H. A. Bintang');
    }

    public function test_pages_fallback_gracefully_when_api_key_missing_or_server_errors(): void
    {
        config()->set('services.simompo.api_key', '');
        Http::fake();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Data statistik dan direktori langsung belum tersedia sementara.');

        config()->set('services.simompo.api_key', 'test-key');
        Http::fake([
            'simompo.test/api/v1/*' => Http::response(['status' => false], 500),
        ]);

        $this->get(route('athletes.index'))
            ->assertOk()
            ->assertSee('Sebagian data langsung sedang tidak tersedia.');
    }
}
