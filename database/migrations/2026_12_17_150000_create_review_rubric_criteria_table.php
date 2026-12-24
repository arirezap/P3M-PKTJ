<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_rubric_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('tahap', 32);
            $table->string('jenis', 32);
            $table->string('kode_kriteria', 64);
            $table->string('nama_kriteria', 160);
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('bobot');
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();

            $table->index(['tahap', 'jenis', 'urutan']);
            $table->unique(['tahap', 'jenis', 'kode_kriteria']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_rubric_criteria');
    }
};
