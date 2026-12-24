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
        Schema::table('researches', function (Blueprint $table) {
            $table->foreignId('proposal_id')
                ->nullable()
                ->after('prodi_id')
                ->constrained('proposals')
                ->nullOnDelete();
        });

        Schema::table('outputs', function (Blueprint $table) {
            $table->foreignId('proposal_id')
                ->nullable()
                ->after('prodi_id')
                ->constrained('proposals')
                ->nullOnDelete();

            $table->foreignId('research_id')
                ->nullable()
                ->after('proposal_id')
                ->constrained('researches')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('outputs', function (Blueprint $table) {
            $table->dropForeign(['research_id']);
            $table->dropForeign(['proposal_id']);
            $table->dropColumn(['research_id', 'proposal_id']);
        });

        Schema::table('researches', function (Blueprint $table) {
            $table->dropForeign(['proposal_id']);
            $table->dropColumn('proposal_id');
        });
    }
};
