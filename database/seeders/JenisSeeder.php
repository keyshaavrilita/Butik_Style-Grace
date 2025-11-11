<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jenis; 

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jenis::insert([
            ['nama_jenis' => 'Dress', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Blazer', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Celana', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
