<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Kasir;

class TransaksiController extends Controller
{
    public function index()
    {
        // Menampilkan semua transaksi beserta relasi kasir dan pelanggan
        $transaksis = Transaksi::with(['kasir', 'pelanggan'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // Ambil data pelanggan dan kasir untuk dropdown
        $pelanggans = Pelanggan::all();
        $kasirs = Kasir::all();
        return view('transaksi.create', compact('pelanggans', 'kasirs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_kasir' => 'required|exists:kasirs,id_kasir',
            'tanggal_transaksi' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,Kredit',
        ]);

        Transaksi::create([
            'id_pelanggan' => $request->id_pelanggan,
            'id_kasir' => $request->id_kasir,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'total_harga' => $request->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pelanggans = Pelanggan::all();
        $kasirs = Kasir::all();
        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'kasirs'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_kasir' => 'required|exists:kasirs,id_kasir',
            'tanggal_transaksi' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,Kredit',
        ]);

        $transaksi->update($request->all());
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'detailTransaksi'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }
}
