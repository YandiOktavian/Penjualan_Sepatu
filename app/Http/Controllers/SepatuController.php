<?php

namespace App\Http\Controllers;

use App\Models\Sepatu;
use App\Models\Kategori; // <--- import model kategori
use Illuminate\Http\Request;

class SepatuController extends Controller
{
    public function index()
    {
        // eager load kategori supaya tidak N+1
        $sepatus = Sepatu::with('kategori')->get();
        return view('sepatu.index', compact('sepatus'));
    }

    public function create()
    {
        // ambil semua kategori untuk dropdown
        $kategoris = Kategori::all();
        return view('sepatu.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sepatu' => 'required|string',
            'merek' => 'required|string',
            'ukuran' => 'required|numeric',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
            'kategori_id' => 'nullable|exists:kategoris,id', // validasi kategori
        ]);

        Sepatu::create($request->only('nama_sepatu','merek','ukuran','stok','harga','kategori_id'));
        return redirect()->route('sepatu.index')->with('success', 'Data sepatu berhasil ditambahkan');
    }

    public function edit($id)
    {
        $sepatu = Sepatu::findOrFail($id);
        $kategoris = Kategori::all(); // <-- kirim juga kategori ke view edit
        return view('sepatu.edit', compact('sepatu', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sepatu' => 'required|string',
            'merek' => 'required|string',
            'ukuran' => 'required|numeric',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        $sepatu = Sepatu::findOrFail($id);
        $sepatu->update($request->only('nama_sepatu','merek','ukuran','stok','harga','kategori_id'));

        return redirect()->route('sepatu.index')->with('success', 'Data sepatu berhasil diperbarui');
    }

    public function destroy($id)
    {
        Sepatu::destroy($id);
        return redirect()->route('sepatu.index')->with('success', 'Data sepatu berhasil dihapus');
    }
}
    