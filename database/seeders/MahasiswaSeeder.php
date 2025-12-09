<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::updateOrCreate(
            ['nim' => '220001234'],
            [
                'nim' => '220001234',
                'nama' => 'Budi Santoso',
                'prodi' => 'Informatika',
                'angkatan' => 2022,
                'email' => 'budi@example.com',
                'password' => Hash::make('rahasia123'),

            ]
        );

        // Tambahkan data lain jika perlu...
    }
} 
