<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'bank_nama')) {
                $table->string('bank_nama', 100)->nullable()->after('keahlian');
            }
            if (! Schema::hasColumn('users', 'bank_rekening')) {
                $table->string('bank_rekening', 50)->nullable()->after('bank_nama');
            }
            if (! Schema::hasColumn('users', 'bank_pemilik')) {
                $table->string('bank_pemilik', 150)->nullable()->after('bank_rekening');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['bank_nama', 'bank_rekening', 'bank_pemilik'],
                fn (string $c) => Schema::hasColumn('users', $c)
            ));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
