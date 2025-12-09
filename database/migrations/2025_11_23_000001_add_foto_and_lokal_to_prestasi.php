<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah kolom foto
        Schema::table('prestasi', function (Blueprint $table) {
            $table->string('foto', 255)->nullable()->after('file_bukti');
        });

        // Update enum tingkat untuk menambahkan 'Lokal'
        // SQLite tidak support ALTER TABLE MODIFY, jadi kita perlu recreate table
        if (DB::getDriverName() === 'sqlite') {
            // Untuk SQLite, kita perlu recreate table
            DB::statement('PRAGMA foreign_keys = OFF');
            
            // Backup data
            DB::statement('CREATE TEMPORARY TABLE prestasi_backup AS SELECT * FROM prestasi');
            
            // Drop table lama
            Schema::dropIfExists('prestasi');
            
            // Recreate dengan enum baru
            Schema::create('prestasi', function(Blueprint $table){
                $table->id('id_prestasi');
                $table->string('nim', 15);
                $table->string('nama_lomba', 100);
                $table->enum('tingkat', ['Lokal', 'Universitas', 'Nasional', 'Internasional']);
                $table->year('tahun');
                $table->string('kategori', 100)->nullable();
                $table->string('juara', 50)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('file_bukti', 255)->nullable();
                $table->string('foto', 255)->nullable();
                $table->timestamps(); 

                // Relasi ke tabel mahasiswa
                $table->foreign('nim')
                      ->references('nim')->on('mahasiswas')
                      ->onUpdate('cascade')
                      ->onDelete('cascade');
            });
            
            // Restore data
            DB::statement('INSERT INTO prestasi (id_prestasi, nim, nama_lomba, tingkat, tahun, kategori, juara, keterangan, file_bukti, foto, created_at, updated_at) 
                          SELECT id_prestasi, nim, nama_lomba, tingkat, tahun, kategori, juara, keterangan, file_bukti, foto, created_at, updated_at FROM prestasi_backup');
            
            // Drop backup
            DB::statement('DROP TABLE prestasi_backup');
            
            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            // Untuk MySQL/PostgreSQL
            DB::statement("ALTER TABLE prestasi MODIFY COLUMN tingkat ENUM('Lokal', 'Universitas', 'Nasional', 'Internasional') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropColumn('foto');
        });

        // Kembalikan enum ke semula
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
            
            DB::statement('CREATE TEMPORARY TABLE prestasi_backup AS SELECT * FROM prestasi');
            
            Schema::dropIfExists('prestasi');
            
            Schema::create('prestasi', function(Blueprint $table){
                $table->id('id_prestasi');
                $table->string('nim', 15);
                $table->string('nama_lomba', 100);
                $table->enum('tingkat', ['Universitas', 'Nasional', 'Internasional']);
                $table->year('tahun');
                $table->string('kategori', 100)->nullable();
                $table->string('juara', 50)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('file_bukti', 255)->nullable();
                $table->timestamps(); 

                $table->foreign('nim')
                      ->references('nim')->on('mahasiswas')
                      ->onUpdate('cascade')
                      ->onDelete('cascade');
            });
            
            DB::statement('INSERT INTO prestasi (id_prestasi, nim, nama_lomba, tingkat, tahun, kategori, juara, keterangan, file_bukti, created_at, updated_at) 
                          SELECT id_prestasi, nim, nama_lomba, tingkat, tahun, kategori, juara, keterangan, file_bukti, created_at, updated_at FROM prestasi_backup 
                          WHERE tingkat IN ("Universitas", "Nasional", "Internasional")');
            
            DB::statement('DROP TABLE prestasi_backup');
            
            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            DB::statement("ALTER TABLE prestasi MODIFY COLUMN tingkat ENUM('Universitas', 'Nasional', 'Internasional') NOT NULL");
        }
    }
};
