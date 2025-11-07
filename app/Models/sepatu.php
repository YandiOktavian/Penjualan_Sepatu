<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sepatu extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'sepatus';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama_sepatu',
        'merek',
        'ukuran',
        'stok',
        'harga',
        'kategori_id', // tambahkan ini
    ];

    /**
     * Relasi ke tabel kategori (Setiap sepatu punya satu kategori)
     */
    public function kategori()
    {
        return $this->belongsTo(\App\Models\Kategori::class, 'kategori_id');
    }
}
