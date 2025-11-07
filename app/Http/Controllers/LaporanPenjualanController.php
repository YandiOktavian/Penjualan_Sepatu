<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');

        $laporan = Transaksi::when($tanggalMulai && $tanggalSelesai, function ($query) use ($tanggalMulai, $tanggalSelesai) {
            $query->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalSelesai]);
        })->get();

        return view('laporan.index', compact('laporan', 'tanggalMulai', 'tanggalSelesai'));
    }
}
