<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('source_wp_id')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('group', 32)->default('profil')->index();
            $table->string('title');
            $table->longText('body');
            $table->timestamp('updated_at_source')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
