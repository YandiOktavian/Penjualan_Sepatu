<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            ['nama_kategori' => 'Sport', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Casual', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Formal', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
