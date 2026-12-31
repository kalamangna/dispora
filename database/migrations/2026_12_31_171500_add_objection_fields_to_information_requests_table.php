<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('information_requests', function (Blueprint $table): void {
            $table->string('objection_ticket', 24)->nullable()->unique()->after('responded_by');
            $table->string('objection_reason', 40)->nullable()->after('objection_ticket');
            $table->text('objection_detail')->nullable()->after('objection_reason');
            $table->string('objection_status', 24)->nullable()->after('objection_detail');
            $table->timestamp('objection_submitted_at')->nullable()->after('objection_status');
            $table->date('objection_due_at')->nullable()->after('objection_submitted_at');
            $table->text('objection_response_note')->nullable()->after('objection_due_at');
            $table->timestamp('objection_responded_at')->nullable()->after('objection_response_note');
            $table->foreignId('objection_responded_by')->nullable()->after('objection_responded_at')->constrained('users')->nullOnDelete();

            $table->index('objection_status');
        });
    }

    public function down(): void
    {
        Schema::table('information_requests', function (Blueprint $table): void {
            $table->dropIndex(['objection_status']);
            $table->dropConstrainedForeignId('objection_responded_by');
            $table->dropColumn([
                'objection_ticket',
                'objection_reason',
                'objection_detail',
                'objection_status',
                'objection_submitted_at',
                'objection_due_at',
                'objection_response_note',
                'objection_responded_at',
            ]);
        });
    }
};
