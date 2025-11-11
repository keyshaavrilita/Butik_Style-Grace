<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pegawais')->insert([
           [
                'nama_pegawai' => "Leon",
                'username' => "LeleOnon",
                'password' => bcrypt('0987654321'),
                'no_telp' => 2334335,
           ],
           
        ]);
    }
}
