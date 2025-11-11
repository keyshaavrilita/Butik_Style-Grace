<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(BarangSeeder::class);
        $this->call(KasirSeeder::class);
        $this->call(PenjualanSeeder::class);
        $this->call(JenisSeeder::class);
        $this->call(PegawaiSeeder::class);
    }

}
