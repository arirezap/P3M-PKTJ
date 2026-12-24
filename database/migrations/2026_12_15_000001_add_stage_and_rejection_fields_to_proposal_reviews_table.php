<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('proposal_reviews', function (Blueprint $table) {
            $table->string('tahap_review', 30)->default('proposal')->after('reviewer_id');
            $table->text('alasan_penolakan')->nullable()->after('catatan_reviewer');
            $table->timestamp('ditolak_review_at')->nullable()->after('disetujui_review_at');
            $table->string('status_review', 30)->default('menunggu')->change();
            $table->index(['proposal_id', 'tahap_review', 'status_review'], 'proposal_reviews_stage_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_reviews', function (Blueprint $table) {
            $table->dropIndex('proposal_reviews_stage_status_idx');
            $table->dropColumn(['tahap_review', 'alasan_penolakan', 'ditolak_review_at']);
        });
    }
};
