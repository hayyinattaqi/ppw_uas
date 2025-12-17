<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\JobVacancy::create([
                'judul' => 'Lowongan Kerja ' . $i,
                'perusahaan' => 'Perusahaan ' . $i,
                'lokasi' => 'Lokasi ' . $i,
                'gaji' => rand(3000000, 10000000),
                'logo' => null,
            ]);
        }
    }
}
