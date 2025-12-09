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
        Schema::table('prestasi', function (Blueprint $table) {
            // Index untuk mempercepat filter
            if (!Schema::hasColumn('prestasi', 'tahun')) {
                // Kolom harus ada; jika tidak, abaikan (lingkungan belum migrasi penuh)
                return;
            }
            $table->index('tahun', 'prestasi_tahun_index');
            $table->index('tingkat', 'prestasi_tingkat_index');
            $table->index('nim', 'prestasi_nim_index');
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswas', 'prodi')) {
                return;
            }
            $table->index('prodi', 'mahasiswas_prodi_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropIndex('prestasi_tahun_index');
            $table->dropIndex('prestasi_tingkat_index');
            $table->dropIndex('prestasi_nim_index');
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropIndex('mahasiswas_prodi_index');
        });
    }
};
