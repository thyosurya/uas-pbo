<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Mahasiswa;
use App\Models\Admin;

class FixPlaintextPasswordsSeeder extends Seeder
{
    public function run(): void
    {
        // Fix Mahasiswa passwords that are not bcrypt hashes
        Mahasiswa::query()->chunkById(100, function ($chunk) {
            foreach ($chunk as $mhs) {
                $pwd = (string) $mhs->password;
                if (!str_starts_with($pwd, '$2y$')) {
                    $mhs->password = Hash::make($pwd);
                    $mhs->save();
                }
            }
        }, 'nim');

        // Fix Admin passwords that are not bcrypt hashes
        Admin::query()->chunkById(100, function ($chunk) {
            foreach ($chunk as $adm) {
                $pwd = (string) $adm->password;
                if (!str_starts_with($pwd, '$2y$')) {
                    $adm->password = Hash::make($pwd);
                    $adm->save();
                }
            }
        }, 'id_admin');
    }
}
