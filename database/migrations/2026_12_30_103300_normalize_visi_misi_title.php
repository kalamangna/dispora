<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'visi-misi')->first();
        if (! $page) {
            return;
        }

        $body = str_replace(
            ['<h2><strong>VISI</strong></h2>', '<h2><strong>MISI</strong></h2>'],
            ['<h3>Visi</h3>', '<h3>Misi</h3>'],
            (string) $page->body,
        );

        DB::table('pages')
            ->where('id', $page->id)
            ->update([
                'title' => 'Visi & Misi',
                'body' => $body,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        $page = DB::table('pages')->where('slug', 'visi-misi')->first();
        if (! $page) {
            return;
        }

        $body = str_replace(
            ['<h3>Visi</h3>', '<h3>Misi</h3>'],
            ['<h2><strong>VISI</strong></h2>', '<h2><strong>MISI</strong></h2>'],
            (string) $page->body,
        );

        DB::table('pages')
            ->where('id', $page->id)
            ->update([
                'title' => 'VISI & MISI',
                'body' => $body,
                'updated_at' => now(),
            ]);
    }
};
