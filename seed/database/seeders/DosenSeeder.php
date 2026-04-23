<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dosen')->insert([
            [
                'nidn' => 'D001',
                'nama' => 'Budi Santoso',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nidn' => 'D002',
                'nama' => 'Sari Dewi',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
