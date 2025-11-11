<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailPenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detail_penjualans')->insert([
            'penjualan_id' => 1,
            'barang_id' => 1,
            'jumlah' => 3,
            'harga_satuan' => 50000,
            'harga' => 100000
        ]);
    }
}
