<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grant_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skema')->unique();
            $table->enum('jenis', ['penelitian', 'pengabdian'])->default('penelitian');
            $table->string('default_sumber_dana')->default('DIPA PKTJ');
            $table->decimal('plafon_anggaran', 15, 2)->nullable();
            $table->boolean('mitra_wajib')->default(false);
            $table->json('luaran_wajib')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('grant_periods', function (Blueprint $table) {
            $table->id();
            $table->string('nama_periode');
            $table->unsignedSmallInteger('tahun_anggaran');
            $table->date('proposal_buka')->nullable();
            $table->date('proposal_tutup')->nullable();
            $table->date('monev_buka')->nullable();
            $table->date('monev_tutup')->nullable();
            $table->date('laporan_buka')->nullable();
            $table->date('laporan_tutup')->nullable();
            $table->text('pengumuman')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grant_periods');
        Schema::dropIfExists('grant_schemes');
    }
};
