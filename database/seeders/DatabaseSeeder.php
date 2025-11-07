<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {

        $this->call([
            AdminSeeder::class,
            PelangganSeeder::class,
            KasirSeeder::class,
            KategoriSeeder::class,
            SepatuSeeder::class,
            TransaksiSeeder::class,
            DetailTransaksiSeeder::class,
            LaporanPenjualanSeeder::class,
        ]);
    }
}
