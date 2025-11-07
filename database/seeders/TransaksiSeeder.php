<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transaksis')->insert([
            [
                'id_pelanggan' => 1,
                'id_kasir' => 1,
                'tanggal_transaksi' => now(),
                'total_harga' => 1500000,
                'metode_pembayaran' => 'Tunai',
            ],
            [
                'id_pelanggan' => 2,
                'id_kasir' => 2,
                'tanggal_transaksi' => now(),
                'total_harga' => 1800000,
                'metode_pembayaran' => 'Kredit',
            ],
        ]);
    }
}
