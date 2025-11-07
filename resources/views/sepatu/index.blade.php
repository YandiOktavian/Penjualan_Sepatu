@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Data Sepatu</h4>
            <a href="{{ route('sepatu.create') }}" class="btn btn-primary mb-3">
                <i class="fa fa-plus"></i> Tambah Sepatu
            </a>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Sepatu</th>
                            <th>Merek</th>
                            <th>Ukuran</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sepatus as $sepatu)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $sepatu->nama_sepatu }}</td>
                                <td>{{ $sepatu->merek }}</td>
                                <td>{{ $sepatu->ukuran }}</td>
                                <td>{{ $sepatu->stok }}</td>
                                <td>Rp {{ number_format($sepatu->harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('sepatu.edit', $sepatu->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('sepatu.destroy', $sepatu->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
