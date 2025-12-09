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
        Schema::create('prestasi', function(Blueprint $table){
            $table->id('id_prestasi');
            $table->string('nim', 15);
            $table->string('nama_lomba', 100);
            $table->enum('tingkat', ['Universitas', 'Nasional', 'Internasional']);
            $table->year('tahun');
            $table->string('juara', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('file_bukti', 255)->nullable();
            $table->timestamps(); 

            // Relasi ke tabel mahasiswa
            $table->foreign('nim')
                  ->references('nim')->on('mahasiswas')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');
        }); 
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
