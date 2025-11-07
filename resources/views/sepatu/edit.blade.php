@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Sepatu</h1>

    <form action="{{ route('sepatu.update', $sepatu->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Sepatu</label>
            <input type="text" name="nama_sepatu" class="form-control" value="{{ $sepatu->nama_sepatu }}" required>
        </div>

        <div class="mb-3">
            <label>Merek</label>
            <input type="text" name="merek" class="form-control" value="{{ $sepatu->merek }}" required>
        </div>

        <div class="mb-3">
            <label>Ukuran</label>
            <input type="number" name="ukuran" class="form-control" value="{{ $sepatu->ukuran }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $sepatu->stok }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $sepatu->harga }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('sepatu.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
