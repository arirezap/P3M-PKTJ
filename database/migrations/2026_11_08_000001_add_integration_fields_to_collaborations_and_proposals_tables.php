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
        Schema::table('collaborations', function (Blueprint $table) {
            $table->foreignId('proposal_id')->nullable()->after('prodi_id')->constrained('proposals')->nullOnDelete();
            $table->decimal('nilai_anggaran', 15, 2)->default(0)->after('status_kerjasama');
        });

        Schema::table('proposals', function (Blueprint $table) {
            $table->foreignId('collaboration_id')->nullable()->after('prodi_id')->constrained('collaborations')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign(['collaboration_id']);
            $table->dropColumn('collaboration_id');
        });

        Schema::table('collaborations', function (Blueprint $table) {
            $table->dropForeign(['proposal_id']);
            $table->dropColumn(['proposal_id', 'nilai_anggaran']);
        });
    }
};
