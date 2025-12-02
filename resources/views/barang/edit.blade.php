@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 750px;">

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <h3 class="fw-bold mb-2">✏ Edit Data Barang</h3>
            <p class="text-muted mb-4">Perbarui informasi barang di bawah ini</p>

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Barang</label>
                    <input type="text" 
                           name="kode" 
                           value="{{ old('kode', $barang->kode) }}"
                           class="form-control @error('kode') is-invalid @enderror"
                           required
                           autofocus>
                    @error('kode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" 
                           name="nama" 
                           value="{{ old('nama', $barang->nama) }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Barang</label>
                    <select name="jenis_barang_id" 
                            class="form-select @error('jenis_barang_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($jenis as $j)
                        <option value="{{ $j->id }}" {{ $barang->jenis_barang_id == $j->id ? 'selected' : '' }}>
                            {{ $j->nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('jenis_barang_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" 
                           step="0.01"
                           name="harga" 
                           value="{{ old('harga', $barang->harga) }}"
                           class="form-control @error('harga') is-invalid @enderror"
                           required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number"
                           name="stok" 
                           value="{{ old('stok', $barang->stok) }}"
                           class="form-control @error('stok') is-invalid @enderror"
                           required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('barang.index') }}" 
                       class="btn btn-secondary">
                        ⬅ Kembali
                    </a>

                    <button class="btn btn-success shadow-sm">
                        ✅ Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
