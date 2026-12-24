<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proposal_final_reports', function (Blueprint $table) {
            $table->string('nama_berkas_laporan', 255)->nullable()->after('file_laporan_akhir');
        });
    }

    public function down(): void
    {
        Schema::table('proposal_final_reports', function (Blueprint $table) {
            $table->dropColumn('nama_berkas_laporan');
        });
    }
};
