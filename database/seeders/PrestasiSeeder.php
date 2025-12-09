<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class PrestasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prestasi')->updateOrInsert(
            ['id_prestasi' => 1],
            [
                'nim' => '220001234',
                'nama_lomba' => 'Lomba Koding',
                'tingkat' => 'Nasional',
                'tahun' => 2025,
                'juara' => '1',
                'keterangan' => 'Tim UNG',
                'file_bukti' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
