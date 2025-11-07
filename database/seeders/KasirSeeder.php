<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kasir;
use Illuminate\Support\Facades\Hash;

class KasirSeeder extends Seeder
{
    public function run(): void
    {
        Kasir::create([
            'nama_kasir' => 'Rian',
            'email' => 'rian@example.com', // pakai email, bukan username
            'password' => Hash::make('12345'),
            'no_telp' => '08123456789',
        ]);
    }
}
