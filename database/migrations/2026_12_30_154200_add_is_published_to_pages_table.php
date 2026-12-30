<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->boolean('is_published')->default(true)->after('body');
        });

        // Jadikan draf otomatis hanya untuk template profil yang masih memuat placeholder [...].
        DB::table('pages')
            ->whereIn('slug', [
                'tugas-pokok-dan-fungsi',
                'struktur-organisasi',
                'sejarah-singkat',
                'maklumat-pelayanan',
            ])
            ->where('body', 'like', '%[%')
            ->update(['is_published' => false]);
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn('is_published');
        });
    }
};
