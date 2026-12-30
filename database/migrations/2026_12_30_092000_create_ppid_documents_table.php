<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppid_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 255);
            $table->string('category', 32);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('document_number', 100)->nullable();
            $table->string('responsible_unit', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->unsignedInteger('file_size')->nullable();
            $table->string('external_url', 500)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['category', 'is_published']);
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppid_documents');
    }
};
