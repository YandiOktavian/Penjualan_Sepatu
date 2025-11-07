<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            'nama_pelanggan' => 'Reno',
            'email' => 'reno@example.com',
            'password' => Hash::make('12345'),
            'alamat' => 'Bandung',
            'no_telp' => '08123456789',
        ]);
    }
}
