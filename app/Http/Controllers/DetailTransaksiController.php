<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Sepatu;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    public function index()
    {
        $details = DetailTransaksi::with(['transaksi', 'sepatu'])->get();
        return view('detail_transaksi.index', compact('details'));
    }

    public function create()
    {
        $transaksi = Transaksi::all();
        $sepatu = Sepatu::all();
        return view('detail_transaksi.create', compact('transaksi', 'sepatu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksis,id_transaksi',
            'id_sepatu' => 'required|exists:sepatus,id_sepatu',
            'jumlah' => 'required|numeric|min:1',
            'subtotal' => 'required|numeric|min:0',
        ]);

        DetailTransaksi::create($request->all());
        return redirect()->route('detail-transaksi.index')->with('success', 'Detail transaksi berhasil ditambahkan');
    }

    public function destroy($id)
    {
        DetailTransaksi::destroy($id);
        return redirect()->route('detail-transaksi.index')->with('success', 'Detail transaksi berhasil dihapus');
    }
}
