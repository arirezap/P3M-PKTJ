<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi penyesuaian identitas Sub Menu 1 Laporan Kegiatan.
     */
    public function up(): void
    {
        Schema::table('proposal_final_reports', function (Blueprint $table) {
            // Memungkinkan penyimpanan draf Sub Menu 1 (Identitas Laporan) sebelum berkas PDF akhir diunggah
            $table->string('file_laporan_akhir')->nullable()->change();

            // 8 Atribut Identitas Laporan (Sub Menu 1 Laporan Kegiatan)
            $table->string('identitas_jenis', 30)->nullable()->after('user_id');
            $table->text('identitas_judul')->nullable()->after('identitas_jenis');
            $table->text('identitas_abstrak')->nullable()->after('identitas_judul');
            $table->string('identitas_kata_kunci')->nullable()->after('identitas_abstrak');
            $table->string('identitas_bidang_fokus')->nullable()->after('identitas_kata_kunci');
            $table->string('identitas_topik_kegiatan')->nullable()->after('identitas_bidang_fokus');
            $table->unsignedSmallInteger('identitas_tahun')->nullable()->after('identitas_topik_kegiatan');
            $table->string('identitas_lokasi_penelitian')->nullable()->after('identitas_tahun');
        });
    }

    /**
     * Kembalikan perubahan migrasi.
     */
    public function down(): void
    {
        Schema::table('proposal_final_reports', function (Blueprint $table) {
            $table->dropColumn([
                'identitas_jenis',
                'identitas_judul',
                'identitas_abstrak',
                'identitas_kata_kunci',
                'identitas_bidang_fokus',
                'identitas_topik_kegiatan',
                'identitas_tahun',
                'identitas_lokasi_penelitian',
            ]);
            $table->string('file_laporan_akhir')->nullable(false)->change();
        });
    }
};
