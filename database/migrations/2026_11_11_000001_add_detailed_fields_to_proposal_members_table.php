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
        Schema::table('proposal_members', function (Blueprint $table) {
            $table->string('nip_nik', 50)->nullable()->after('nidn_nim');
            $table->string('jabatan_fungsional', 100)->nullable()->after('nip_nik');
            $table->string('prodi', 50)->nullable()->after('jabatan_fungsional');
            $table->string('fakultas_prodi', 150)->nullable()->after('prodi');
            $table->string('angkatan', 50)->nullable()->after('fakultas_prodi');
            $table->string('status_anggota', 100)->default('Dosen Internal PKTJ')->after('angkatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_members', function (Blueprint $table) {
            $table->dropColumn([
                'nip_nik',
                'jabatan_fungsional',
                'prodi',
                'fakultas_prodi',
                'angkatan',
                'status_anggota',
            ]);
        });
    }
};
