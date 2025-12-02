@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 600px;">

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <h3 class="fw-bold mb-2">✏ Edit Jenis Barang</h3>
            <p class="text-muted mb-4">Perbarui data jenis barang di bawah ini</p>

            <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Jenis</label>
                    <input type="text" 
                           name="nama" 
                           value="{{ old('nama', $jenis->nama) }}" 
                           class="form-control @error('nama') is-invalid @enderror"
                           required
                           autofocus>

                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('jenis.index') }}" 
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
