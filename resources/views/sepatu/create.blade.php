@extends('layouts.master')
@section('title', 'Tambah Sepatu')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Tambah Sepatu Baru</h4>
        <form action="{{ route('sepatu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Sepatu</label>
                    <input type="text" name="nama_sepatu" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Ukuran</label>
                    <input type="number" name="ukuran" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('sepatu.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
