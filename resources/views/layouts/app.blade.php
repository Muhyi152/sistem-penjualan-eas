<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI Penjualan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

   <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f3f5ff 0%, #f4f6fb 260px);
            color: #1e293b;
        }
        /* Sidebar Putih Bersih */
        .sidebar.offcanvas-lg {
            width: 260px;
            flex-shrink: 0;
            background-color: #ffffff !important;
            --bs-offcanvas-bg: #ffffff;
            border-right: 1px solid #e2e8f0;
            color: #334155;
        }
        .sidebar .brand {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .sidebar .nav-link {
            color: #475569;
            padding: 0.7rem 1rem;
            margin: 0.2rem 0.85rem;
            border-radius: 0.6rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover {
            color: #4f46e5;
            background-color: #eef2ff;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
        }
        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1.5rem;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
        .card-header {
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 1rem !important;
            border-top-right-radius: 1rem !important;
            padding: 1rem 1.25rem;
        }
        /* KPI Pastel Cards Seragam */
        .kpi-card {
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 1rem;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.08);
        }
        .kpi-cyan   { background: linear-gradient(135deg, #ecfeff 0%, #ffffff 100%); }
        .kpi-purple { background: linear-gradient(135deg, #f5f3ff 0%, #ffffff 100%); }
        .kpi-blue   { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); }
        .kpi-green  { background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); }
        .kpi-rose   { background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%); }
        .kpi-amber  { background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); }

        .kpi-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        /* Tabel Header Berwarna Soft Indigo */
        .table thead th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #4338ca;
            background-color: #eef2ff;
            border-bottom: 1px solid #e0e7ff;
            padding-top: 0.9rem;
            padding-bottom: 0.9rem;
            font-weight: 700;
        }
        .table tbody tr:hover {
            background-color: #f8faff;
        }
        .btn {
            border-radius: 0.6rem;
            font-weight: 500;
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        /* Tombol Aksi Kotak Soft (Seperti Referensi Pelanggan) */
        .btn-icon-view {
            width: 32px; height: 32px;
            padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.5rem;
            background-color: #e0f2fe; color: #0284c7; border: none;
        }
        .btn-icon-view:hover { background-color: #0284c7; color: #ffffff; }

        .btn-icon-edit {
            width: 32px; height: 32px;
            padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.5rem;
            background-color: #eef2ff; color: #4f46e5; border: none;
        }
        .btn-icon-edit:hover { background-color: #4f46e5; color: #ffffff; }

        .btn-icon-delete {
            width: 32px; height: 32px;
            padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.5rem;
            background-color: #ffe4e6; color: #e11d48; border: none;
        }
        .btn-icon-delete:hover { background-color: #e11d48; color: #ffffff; }

        /* Class Kompatibilitas Halaman Kategori & Lainnya */
        .badge-produk-count { background-color: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
        .btn-action-edit { background-color: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
        .btn-action-edit:hover { background-color: #4f46e5; color: #ffffff; }
        .btn-action-delete { background-color: #ffe4e6; color: #e11d48; border: 1px solid #fecdd3; }
        .btn-action-delete:hover { background-color: #e11d48; color: #ffffff; }

        /* Pagination Indigo */
        .pagination .page-item.active .page-link {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
       /* Pagination Indigo */
        .pagination .page-link {
            color: #4f46e5;
            border-radius: 0.5rem;
            margin: 0 2px;
        }
        .pagination .page-item.active .page-link {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff !important;
        }
    </style>
</head>
<body>
<div class="d-flex min-vh-100">
    {{-- Sidebar --}}
    <aside class="sidebar offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" id="sidebarMenu">
        <div class="brand d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="text-dark text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px;">
                    <i class="bi bi-shop"></i>
                </span>
                <span>SI Penjualan</span>
            </a>
            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"></button>
        </div>

        <div class="py-3 flex-grow-1">
            <small class="text-uppercase text-muted fw-semibold px-4 d-block mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">Menu Utama</small>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}" href="{{ route('kategoris.index') }}">
                    <i class="bi bi-tags-fill"></i> Kategori
                </a>
                <a class="nav-link {{ request()->routeIs('produks.*') ? 'active' : '' }}" href="{{ route('produks.index') }}">
                    <i class="bi bi-box-seam-fill"></i> Produk
                </a>
                <a class="nav-link {{ request()->routeIs('pelanggans.*') ? 'active' : '' }}" href="{{ route('pelanggans.index') }}">
                    <i class="bi bi-people-fill"></i> Pelanggan
                </a>

                <small class="text-uppercase text-muted fw-semibold px-4 d-block mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">Operasional & Laporan</small>
                <a class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}" href="{{ route('transaksis.index') }}">
                    <i class="bi bi-receipt-cutoff"></i> Transaksi
                </a>
                <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                    <i class="bi bi-diagram-3-fill"></i> Laporan Join
                </a>
            </nav>
        </div>

        <div class="p-3 border-top small text-muted text-center">
            Project EAS Laravel &copy; {{ date('Y') }}
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="fw-semibold text-secondary">@yield('title', 'Dashboard')</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('transaksis.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
                </a>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->has('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>