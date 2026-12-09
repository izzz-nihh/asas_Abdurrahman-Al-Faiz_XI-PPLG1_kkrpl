<?php

namespace Database\Seeders;

use App\Models\DataDiri;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataDiriSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        DataDiri::firstOrCreate(
            ['user_id' => $user->id],
            [
                'foto'            => null,
                'alamat'          => 'Jl. Raya No. 123, Jakarta',
                'jenis_kelamin'   => 'L',
                'agama'           => 'Islam',
                'kewarganegaraan' => 'WNI',
                'status'          => 'Belum Menikah',
                'tentang_saya'    => 'Saya siswa jurusan PPLG yang tertarik pada pengembangan website dan aplikasi.',
                'kontak'          => 'hizabdurrahmanal4@gmail.com',
            ]
        );
    }
}