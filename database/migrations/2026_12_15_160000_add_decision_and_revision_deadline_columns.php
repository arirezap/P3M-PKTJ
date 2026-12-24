<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            if (! Schema::hasColumn('proposals', 'batas_waktu_revisi')) {
                $table->date('batas_waktu_revisi')->nullable()->after('catatan_admin');
            }
            if (! Schema::hasColumn('proposals', 'keputusan_proposal_at')) {
                $table->timestamp('keputusan_proposal_at')->nullable()->after('batas_waktu_revisi');
            }
        });

        Schema::table('proposal_monevs', function (Blueprint $table) {
            if (! Schema::hasColumn('proposal_monevs', 'batas_waktu_revisi')) {
                $table->date('batas_waktu_revisi')->nullable()->after('catatan_reviewer');
            }
            if (! Schema::hasColumn('proposal_monevs', 'keputusan_monev_at')) {
                $table->timestamp('keputusan_monev_at')->nullable()->after('batas_waktu_revisi');
            }
        });

        Schema::table('proposal_final_reports', function (Blueprint $table) {
            if (! Schema::hasColumn('proposal_final_reports', 'batas_waktu_revisi')) {
                $table->date('batas_waktu_revisi')->nullable()->after('catatan_reviewer');
            }
            if (! Schema::hasColumn('proposal_final_reports', 'keputusan_laporan_at')) {
                $table->timestamp('keputusan_laporan_at')->nullable()->after('batas_waktu_revisi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['batas_waktu_revisi', 'keputusan_proposal_at'],
                fn (string $c) => Schema::hasColumn('proposals', $c)
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('proposal_monevs', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['batas_waktu_revisi', 'keputusan_monev_at'],
                fn (string $c) => Schema::hasColumn('proposal_monevs', $c)
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('proposal_final_reports', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['batas_waktu_revisi', 'keputusan_laporan_at'],
                fn (string $c) => Schema::hasColumn('proposal_final_reports', $c)
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
