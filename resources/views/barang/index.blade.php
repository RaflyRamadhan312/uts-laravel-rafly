@extends('layouts.app')

@section('content')

  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold mb-0">📦 Data Barang</h2>
        <small class="text-muted">Manajemen data persediaan barang</small>
      </div>

      <a href="{{ route('barang.create') }}" class="btn btn-primary shadow-sm">
        ➕ Tambah Barang
      </a>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-body p-0">

        @if ($barang->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
              <thead class="table-primary">
                <tr>
                  <th>ID</th>
                  <th>Kode</th>
                  <th>Nama Barang</th>
                  <th>Jenis</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>

              <tbody>
                @foreach ($barang as $b)
                  <tr>
                    <td>{{ $b->id }}</td>
                    <td><span class="fw-semibold text-primary">{{ $b->kode }}</span></td>
                    <td>{{ $b->nama }}</td>
                    <td>
                      <span class="badge bg-info text-dark px-3 py-2">
                        {{ $b->jenis->nama }}
                      </span>
                    </td>
                    <td class="fw-bold">
                      Rp {{ number_format($b->harga, 0, ',', '.') }}
                    </td>
                    <td>
                      @if($b->stok <= 5)
                        <span class="badge bg-danger px-3 py-2">Stok Rendah ({{ $b->stok }})</span>
                      @else
                        <span class="badge bg-success px-3 py-2">{{ $b->stok }}</span>
                      @endif
                    </td>

                    <td class="text-center">

                      <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm shadow-sm me-1">
                        ✏ Edit
                      </a>

                      <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm shadow-sm"
                          onclick="return confirm('Yakin ingin menghapus data ini?')">
                          🗑 Hapus
                        </button>
                      </form>

                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

        @else
          <div class="text-center py-5">
            <h5 class="text-muted">Belum ada data barang</h5>
            <a href="{{ route('barang.create') }}" class="btn btn-primary mt-3">
              Tambah Pertama ✔
            </a>
          </div>
        @endif

      </div>
    </div>

  </div>

@endsection