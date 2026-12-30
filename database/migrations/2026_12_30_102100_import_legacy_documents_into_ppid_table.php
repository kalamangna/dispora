<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** @var list<string> */
    private array $legacySlugs = ['dokumen-arsip', 'dokumen-publik-2024'];

    /**
     * @return list<array<string, mixed>>
     */
    private function records(): array
    {
        $now = now();

        return [
            [
                'title' => 'LKJ Dispora Sinjai Tahun 2024',
                'category' => 'berkala',
                'year' => 2024,
                'document_number' => null,
                'responsible_unit' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
                'description' => 'Laporan Kinerja Instansi Pemerintah (LKJ) tahun 2024.',
                'file_path' => null,
                'file_size' => null,
                'external_url' => 'https://drive.google.com/file/d/13koWD9Du_U9um2d5iVJXHHVOHgMUn-cf/view?pli',
                'is_published' => true,
                'published_at' => '2025-05-14 15:16:41',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'IKU Dispora 2024-2026',
                'category' => 'berkala',
                'year' => 2024,
                'document_number' => null,
                'responsible_unit' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
                'description' => 'Indikator Kinerja Utama (IKU) periode 2024-2026.',
                'file_path' => null,
                'file_size' => null,
                'external_url' => 'https://drive.google.com/file/d/13nsljcHEukzl-BGXNJF-1oB248kg-Of2/view?usp=drivesd',
                'is_published' => true,
                'published_at' => '2025-05-14 15:16:41',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'File Proses Bisnis (PROBIS)',
                'category' => 'setiap_saat',
                'year' => null,
                'document_number' => null,
                'responsible_unit' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
                'description' => 'Kumpulan dokumen proses bisnis dan tata kelola dinas.',
                'file_path' => null,
                'file_size' => null,
                'external_url' => 'https://drive.google.com/drive/folders/1w5y8litLd0Nh84XJ4KnTl2aj30OCqE_6?usp=sharing',
                'is_published' => true,
                'published_at' => '2022-07-27 02:12:40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'SK Pengguna Anggaran (PA) 2022',
                'category' => 'setiap_saat',
                'year' => 2022,
                'document_number' => null,
                'responsible_unit' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
                'description' => 'Surat Keputusan Pengguna Anggaran tahun 2022.',
                'file_path' => '/documents/SK-PA-2022.pdf',
                'file_size' => is_file(public_path('documents/SK-PA-2022.pdf'))
                    ? (int) filesize(public_path('documents/SK-PA-2022.pdf'))
                    : 2919623,
                'external_url' => null,
                'is_published' => true,
                'published_at' => '2022-07-27 02:12:40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'LKJ Dispora Tahun 2021',
                'category' => 'berkala',
                'year' => 2021,
                'document_number' => null,
                'responsible_unit' => 'Dinas Pemuda dan Olahraga Kabupaten Sinjai',
                'description' => 'Laporan Kinerja Instansi Pemerintah (LKJ) tahun 2021.',
                'file_path' => '/documents/2021-LKJ-Dispora.pdf',
                'file_size' => is_file(public_path('documents/2021-LKJ-Dispora.pdf'))
                    ? (int) filesize(public_path('documents/2021-LKJ-Dispora.pdf'))
                    : 491666,
                'external_url' => null,
                'is_published' => true,
                'published_at' => '2022-07-27 02:12:40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->records() as $record) {
            $exists = DB::table('ppid_documents')
                ->where('title', $record['title'])
                ->exists();

            if (! $exists) {
                DB::table('ppid_documents')->insert($record);
            }
        }

        // Hapus halaman arsip dokumen lama agar tidak tampil ganda di /ppid.
        DB::table('pages')
            ->where('group', 'dokumen')
            ->whereIn('slug', $this->legacySlugs)
            ->delete();
    }

    public function down(): void
    {
        $titles = array_column($this->records(), 'title');

        DB::table('ppid_documents')
            ->whereIn('title', $titles)
            ->delete();
    }
};
