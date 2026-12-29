<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Isi username untuk baris lama bila ada agar kolom bisa diwajibkan.
        DB::table('users')
            ->whereNull('username')
            ->orderBy('id')
            ->get(['id'])
            ->each(function (object $row): void {
                DB::table('users')
                    ->where('id', $row->id)
                    ->update(['username' => 'user_'.$row->id]);
            });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['email']);
            $table->dropColumn(['email', 'email_verified_at']);
            $table->string('username', 64)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 64)->nullable()->change();
            $table->string('email')->nullable()->unique()->after('username');
            $table->timestamp('email_verified_at')->nullable()->after('email');
        });
    }
};
