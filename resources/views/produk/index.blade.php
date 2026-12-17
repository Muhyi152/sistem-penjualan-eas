@extends('layouts.app')
@section('title', 'Manajemen Produk')

@section('content')
<style>
    .nav-underline-custom .nav-link {
        color: #64748b;
        font-weight: 500;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 0.65rem 0.25rem;
        margin-right: 1.5rem;
    }
    .nav-underline-custom .nav-link.active {
        color: #4f46e5;
        border-bottom-color: #4f46e5;
        background: transparent;
        font-weight: 600;
    }
    .filter-chip {
        background-color: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
        font-size: 0.82rem;
        font-weight: 500;
        padding: 0.35rem 0.75rem;
        border-radius: 0.5rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
    }
</style>

{{-- Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
            <i class="bi bi-box-seam-fill fs-5"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-0">Manajemen Produk</h3>
            <p class="text-muted small mb-0">Kelola stok, kategori, harga, dan foto produk toko Anda.</p>
        </div>
    </div>
    <a href="{{ route('produks.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

{{-- Underline Tabs --}}
<ul class="nav nav-underline-custom border-bottom mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $stokFilter === 'semua' ? 'active' : '' }}"
           href="{{ route('produks.index', array_merge(request()->except('page'), ['stok_filter' => 'semua'])) }}">
            Semua Produk
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $stokFilter === 'tersedia' ? 'active' : '' }}"
           href="{{ route('produks.index', array_merge(request()->except('page'), ['stok_filter' => 'tersedia'])) }}">
            Stok Aman (&gt;5)
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $stokFilter === 'menipis' ? 'active' : '' }}"
           href="{{ route('produks.index', array_merge(request()->except('page'), ['stok_filter' => 'menipis'])) }}">
            Stok Menipis (&le;5)
        </a>
    </li>
</ul>

{{-- 3 KPI Pastel Cards (Seragam dengan Dashboard & Pelanggan) --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #6366f1;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Produk</span>
                        <h3 class="fw-bold mb-0">{{ $totalProdukAll }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                    <i class="bi bi-arrow-up-short"></i> Aktif
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card kpi-green h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #10b981;">
                        <i class="bi bi-stack"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Unit Stok</span>
                        <h3 class="fw-bold mb-0">{{ number_format($totalStokAll, 0, ',', '.') }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #e0f2fe; color: #0284c7;">
                    Siap Jual
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card {{ $stokMenipisCount > 0 ? 'kpi-rose' : 'kpi-cyan' }} h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: {{ $stokMenipisCount > 0 ? '#f59e0b' : '#06b6d4' }};">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Perlu Restock</span>
                        <h3 class="fw-bold mb-0">{{ $stokMenipisCount }}</h3>
                    </div>
                </div>
                @if($stokMenipisCount > 0)
                    <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">
                        Stok Menipis
                    </span>
                @else
                    <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                        Semua Aman
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tabel Card --}}
<div class="card overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-6">Daftar Produk</span>
            <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: #4f46e5;">
                {{ $produks->total() }} Data
            </span>
        </div>

        <form action="{{ route('produks.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <input type="hidden" name="stok_filter" value="{{ $stokFilter }}">

            @if($kategoriId)
                @php $katAktif = $kategoris->firstWhere('id', $kategoriId); @endphp
                <a href="{{ route('produks.index', ['search' => $search, 'stok_filter' => $stokFilter]) }}" class="filter-chip">
                    {{ $katAktif->nama_kategori ?? 'Kategori' }} <i class="bi bi-x"></i>
                </a>
            @endif

            <select name="kategori_id" onchange="this.form.submit()" class="form-select form-select-sm bg-light" style="width: 185px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ $kategoriId == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <div class="input-group input-group-sm" style="width: 230px;">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control bg-light border-start-0"
                       placeholder="Cari produk / kode..." value="{{ $search }}">
            </div>

            @if($search || $kategoriId)
                <a href="{{ route('produks.index', ['stok_filter' => $stokFilter]) }}" class="btn btn-light border btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Produk</th>
                    <th>Status</th>
                    <th>Kategori & Deskripsi</th>
                    <th>Harga</th>
                    <th style="min-width: 165px;">Level Stok</th>
                    <th class="pe-4 text-end" width="145">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $produk)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}"
                                     width="44" height="44"
                                     class="rounded-circle object-fit-cover border shadow-sm flex-shrink-0">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 44px; height: 44px; background-color: #eef2ff; color: #4f46e5;">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold text-dark">{{ $produk->nama_produk }}</div>
                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">
                                    {{ $produk->kode_produk }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($produk->stok > 5)
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                                &bull; Tersedia
                            </span>
                        @elseif($produk->stok > 0)
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">
                                &bull; Menipis
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #ffe4e6; color: #e11d48;">
                                &bull; Habis
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge rounded-pill badge-produk-count px-2 py-1 fw-semibold mb-1">
                            {{ $produk->kategori->nama_kategori }}
                        </span>
                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($produk->deskripsi ?? 'Tidak ada deskripsi', 36) }}</div>
                    </td>
                    <td class="fw-bold" style="color: #4f46e5;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </td>
                    <td>
                        @php $persenStok = min($produk->stok, 100); @endphp
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 7px; background-color: #eef2ff;">
                                <div class="progress-bar rounded-pill"
                                     style="width: {{ $persenStok }}%; background: {{ $produk->stok <= 5 ? '#f59e0b' : 'linear-gradient(90deg, #4f46e5, #06b6d4)' }};">
                                </div>
                            </div>
                            <span class="small text-dark fw-semibold" style="min-width: 45px;">{{ $produk->stok }} pcs</span>
                        </div>
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('produks.show', $produk) }}" class="btn-icon-view" title="Detail">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="{{ route('produks.edit', $produk) }}" class="btn-icon-edit" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('produks.destroy', $produk) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus produk {{ $produk->nama_produk }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon-delete" title="Hapus">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">Produk tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($produks->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $produks->links() }}
    </div>
    @endif
</div>
@endsection