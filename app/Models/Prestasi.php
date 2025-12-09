<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prestasi extends Model
{
    use HasFactory;

    // Nama tabel non-standar (default pluralisasi akan menjadi 'prestasies')
    protected $table = 'prestasi';

    // Primary key custom dari migrasi
    protected $primaryKey = 'id_prestasi';

    // Kolom yang dapat diisi mass-assignment
    protected $fillable = [
        'nim',
        'nama_lomba',
        'tingkat',
        'tahun',
        'kategori',
        'juara',
        'keterangan',
        'file_bukti',
        'foto',
    ];

    // Casting sederhana (opsional)
    protected $casts = [
        'tahun' => 'integer',
    ];

    // Relasi ke Mahasiswa: banyak prestasi dimiliki satu mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}
