<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @return list<array<string, mixed>>
     */
    private function records(): array
    {
        $now = now();

        return [
            [
                'source_wp_id' => null,
                'slug' => 'tugas-pokok-dan-fungsi',
                'group' => 'profil',
                'title' => 'Tugas Pokok & Fungsi',
                'body' => '<p>Berdasarkan [nomor dan tahun Perbup SOTK Dispora Sinjai], Dinas Pemuda dan Olahraga Kabupaten Sinjai melaksanakan urusan pemerintahan daerah di bidang kepemudaan dan keolahragaan.</p>'
                    .'<h3>Tugas Pokok</h3>'
                    .'<p>Membantu Bupati dalam menyelenggarakan urusan pemerintahan di bidang [isi ringkasan tugas pokok sesuai Perbup].</p>'
                    .'<h3>Fungsi</h3>'
                    .'<ol>'
                    .'<li>Perumusan kebijakan teknis di bidang kepemudaan dan keolahragaan.</li>'
                    .'<li>Pelaksanaan kebijakan di bidang [isi bidang sesuai struktur resmi].</li>'
                    .'<li>Pelaksanaan evaluasi dan pelaporan kinerja bidang kepemudaan dan keolahragaan.</li>'
                    .'<li>Pelaksanaan administrasi dinas.</li>'
                    .'<li>Pelaksanaan fungsi lain yang diberikan oleh Bupati terkait tugas dan fungsinya.</li>'
                    .'</ol>',
                'updated_at_source' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'source_wp_id' => null,
                'slug' => 'struktur-organisasi',
                'group' => 'profil',
                'title' => 'Struktur Organisasi',
                'body' => '<p>Susunan organisasi Dinas Pemuda dan Olahraga Kabupaten Sinjai mengacu pada [nomor dan tahun Perbup SOTK].</p>'
                    .'<h3>Unsur Pimpinan dan Sekretariat</h3>'
                    .'<ul>'
                    .'<li>Kepala Dinas: [nama lengkap beserta gelar]</li>'
                    .'<li>Sekretaris Dinas: [nama lengkap beserta gelar]</li>'
                    .'<li>Subbagian [nama subbagian]: [nama pejabat]</li>'
                    .'</ul>'
                    .'<h3>Bidang Teknis</h3>'
                    .'<ul>'
                    .'<li>Bidang [nama bidang 1]: [nama pejabat]</li>'
                    .'<li>Bidang [nama bidang 2]: [nama pejabat]</li>'
                    .'<li>Bidang [nama bidang 3]: [nama pejabat]</li>'
                    .'</ul>'
                    .'<p><em>Opsional: sisipkan bagan struktur organisasi berformat JPG, PNG, atau WebP maks. 2 MB lewat tombol gambar di editor.</em></p>',
                'updated_at_source' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'source_wp_id' => null,
                'slug' => 'sejarah-singkat',
                'group' => 'profil',
                'title' => 'Sejarah Singkat',
                'body' => '<p>Dinas Pemuda dan Olahraga Kabupaten Sinjai dibentuk pada tahun [tahun pembentukan] berdasarkan [dasar hukum Perda/Perbup].</p>'
                    .'<h3>Perkembangan Kelembagaan</h3>'
                    .'<ul>'
                    .'<li>[Tahun]: [perubahan nama, status, atau penggabungan unit]</li>'
                    .'<li>[Tahun]: [perpindahan kantor atau pemekaran bidang]</li>'
                    .'<li>[Tahun]: [penyesuaian struktur terbaru]</li>'
                    .'</ul>',
                'updated_at_source' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'source_wp_id' => null,
                'slug' => 'maklumat-pelayanan',
                'group' => 'profil',
                'title' => 'Maklumat Pelayanan',
                'body' => '<p>Kami berupaya memberikan pelayanan publik di bidang kepemudaan, keolahragaan, dan informasi publik secara transparan, tepat waktu, dan sesuai ketentuan peraturan perundang-undangan.</p>'
                    .'<h3>Jam Pelayanan Kantor</h3>'
                    .'<ul>'
                    .'<li>Senin–Kamis: [mis. 08.00–16.00 WITA]</li>'
                    .'<li>Jumat: [mis. 08.00–16.30 WITA]</li>'
                    .'<li>Sabtu, Minggu, dan hari libur nasional: Tutup</li>'
                    .'</ul>'
                    .'<h3>Kanal Pengaduan &amp; Informasi</h3>'
                    .'<ul>'
                    .'<li>Alamat: Jl. Bulu Kunyi, Kel. Biringere, Kec. Sinjai Utara</li>'
                    .'<li>Email: [email resmi dinas]</li>'
                    .'<li>Telepon / WhatsApp: [nomor resmi dinas]</li>'
                    .'</ul>',
                'updated_at_source' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->records() as $record) {
            $exists = DB::table('pages')
                ->where('slug', $record['slug'])
                ->exists();

            if (! $exists) {
                DB::table('pages')->insert($record);
            }
        }
    }

    public function down(): void
    {
        $slugs = array_column($this->records(), 'slug');

        DB::table('pages')
            ->where('group', 'profil')
            ->whereIn('slug', $slugs)
            ->delete();
    }
};
