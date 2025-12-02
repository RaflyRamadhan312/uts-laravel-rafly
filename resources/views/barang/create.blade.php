@extends('layouts.app')
@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ Tambah Barang</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kode Barang</label>
                            <input type="text" name="kode" class="form-control" placeholder="Masukkan kode barang" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Barang</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Barang</label>
                            <select name="jenis_barang_id" class="form-select" required>
                                <option value="">-- Pilih Jenis Barang --</option>
                                @foreach ($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga</label>
                            <input type="number" step="0.01" name="harga" class="form-control" placeholder="Masukkan harga" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok" required>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                                ⬅ Kembali
                            </a>

                            <button class="btn btn-success">
                                ✅ Simpan Barang
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
