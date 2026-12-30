<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('information_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('ticket_number', 24)->unique();
            $table->string('applicant_name', 150);
            $table->string('applicant_email', 150)->nullable();
            $table->string('applicant_phone', 30)->nullable();
            $table->string('applicant_address', 300);
            $table->text('information_detail');
            $table->string('usage_purpose', 500);
            $table->string('delivery_method', 32);
            $table->string('status', 24)->default('diajukan');
            $table->date('due_at');
            $table->text('response_note')->nullable();
            $table->string('response_file_path', 255)->nullable();
            $table->unsignedInteger('response_file_size')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('due_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('information_requests');
    }
};
