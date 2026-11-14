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
        Schema::table('proposal_budgets', function (Blueprint $table) {
            $table->string('detail_item')->nullable()->after('uraian');
            $table->string('penggunaan')->nullable()->after('detail_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposal_budgets', function (Blueprint $table) {
            $table->dropColumn(['detail_item', 'penggunaan']);
        });
    }
};
