<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        Guru::insert([
            ['nama_guru' => 'pa andi', 'nip' => '123456789', 'mata_pelajaran' => 'figma', 'created_at' => now(), 'updated_at' => now()],
            ['nama_guru' => 'bu suminar', 'nip' => null, 'mata_pelajaran' => 'Basis Data', 'created_at' => now(), 'updated_at' => now()],
            ['nama_guru' => 'pa bintang', 'nip' => null, 'mata_pelajaran' => 'Pemrograman Dasar', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}