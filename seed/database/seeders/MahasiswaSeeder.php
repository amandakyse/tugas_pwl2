<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'npm' => '23001',
                'nidn' => 'D001',
                'nama' => 'Andi',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'npm' => '23002',
                'nidn' => 'D002',
                'nama' => 'Rina',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
