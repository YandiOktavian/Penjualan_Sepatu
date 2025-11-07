<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_admin',
        'username',
        'password',
    ];

    // Relasi: Admin memiliki banyak laporan
    public function laporanPenjualan()
    {
        return $this->hasMany(LaporanPenjualan::class, 'id_admin');
    }
}
