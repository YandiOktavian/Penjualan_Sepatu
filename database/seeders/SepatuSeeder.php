<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sepatu;

class SepatuSeeder extends Seeder
{
    public function run()
    {
        Sepatu::create([
            'nama_sepatu' => 'Air Jordan 1',
            'merek' => 'Nike',
            'ukuran' => 42,
            'stok' => 10,
            'harga' => 2500000,
        ]);

        Sepatu::create([
            'nama_sepatu' => 'Superstar',
            'merek' => 'Adidas',
            'ukuran' => 41,
            'stok' => 8,
            'harga' => 1500000,
        ]);
    }
}
