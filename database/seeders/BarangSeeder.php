<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'photo' => 'nophoto.jpg',
                'nama_barang' => 'Dress Satin Elegan',
                'id_jenis' => 1,
                'ukuran' => 'L',
                'warna' => 'putih',
                'stok' => 10,
            ],
            [
                'photo' => 'nophoto.jpg',
                'nama_barang' => 'Blazer Formal Wanita',
                'id_jenis' => 2,
                'ukuran' => 'L',
                'warna' => 'hitam',
                'stok' => 18,

            ],
            [
                'photo' => 'nophoto.jpg',
                'nama_barang' => 'Blouse Ruffle Elegan',
                'id_jenis' => 3,
                'ukuran' => 'M',
                'warna' => 'putih',
                'stok' => 7,

            ],

        ]);
    }
}
