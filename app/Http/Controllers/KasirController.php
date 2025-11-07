<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $kasirs = Kasir::all();
        return view('kasir.index', compact('kasirs'));
    }

    public function create()
    {
        return view('kasir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kasir' => 'required',
            'username' => 'required|unique:kasirs',
            'password' => 'required|min:5',
            'no_hp' => 'required'
        ]);

        Kasir::create([
            'nama_kasir' => $request->nama_kasir,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('kasir.edit', compact('kasir'));
    }

    public function update(Request $request, $id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->update($request->all());
        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kasir::destroy($id);
        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus');
    }
}
