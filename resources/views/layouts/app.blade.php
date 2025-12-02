<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'CRUD Barang' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.25rem;
        }
        .nav-link {
            font-weight: 500;
        }
        .nav-link.active {
            color: #ffc107 !important;
        }
        .content-wrapper {
            min-height: calc(100vh - 120px);
        }
        footer {
            padding: 15px 0;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="{{ route('barang.index') }}">📦 CRUD Barang</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}"
                       href="{{ route('barang.index') }}">
                        Barang
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <a class="nav-link {{ request()->routeIs('jenis.*') ? 'active' : '' }}"
                       href="{{ route('jenis.index') }}">
                        Jenis
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<div class="container content-wrapper py-4">
    @yield('content')
</div>

<footer class="bg-dark text-white text-center">
    <div class="container">
        © {{ date('Y') }} CRUD Barang – Uts-Rafly Ramadhan
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
