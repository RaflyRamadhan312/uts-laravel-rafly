@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">🧾 Data Jenis Barang</h2>
            <small class="text-muted">Kategori atau pengelompokan barang</small>
        </div>

        <a href="{{ route('jenis.create') }}" class="btn btn-primary shadow-sm">
            ➕ Tambah Jenis
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">

            @if ($jenis->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">

                    <thead class="table-primary">
                        <tr>
                            <th width="80">ID</th>
                            <th>Nama Jenis</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($jenis as $j)
                        <tr>
                            <td>{{ $j->id }}</td>
                            <td class="fw-semibold">{{ $j->nama }}</td>

                            <td class="text-center">

                                <a href="{{ route('jenis.edit', $j->id) }}" 
                                   class="btn btn-warning btn-sm shadow-sm me-1">
                                    ✏ Edit
                                </a>

                                <form action="{{ route('jenis.destroy', $j->id) }}" 
                                      method="POST" 
                                      class="d-inline">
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
                <h5 class="text-muted">Belum ada data jenis barang</h5>
                <a href="{{ route('jenis.create') }}" class="btn btn-primary mt-3">
                    Tambah Pertama ✔
                </a>
            </div>

            @endif

        </div>
    </div>

</div>

@endsection
