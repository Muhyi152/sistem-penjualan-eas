@extends('layouts.app')
@section('title', 'Laporan Join Database')

@section('content')
<style>
    .nav-underline-custom .nav-link {
        color: #64748b;
        font-weight: 500;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 0.65rem 0.25rem;
        margin-right: 1.5rem;
        cursor: pointer;
    }
    .nav-underline-custom .nav-link.active {
        color: #4f46e5;
        border-bottom-color: #4f46e5;
        background: transparent;
        font-weight: 600;
    }
</style>

@php
    $leftNullCount = $leftJoinData->whereNull('kode_transaksi')->count();
    $rightNullCount = $rightJoinData->whereNull('transaksi_id')->count();
@endphp

{{-- Header Halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
            <i class="bi bi-diagram-3-fill fs-5"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-0">Laporan Pengolahan Data (SQL Join)</h3>
            <p class="text-muted small mb-0">Demonstrasi relasi antar tabel menggunakan Inner Join, Left Join, dan Right Join.</p>
        </div>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-light border btn-sm px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

{{-- Tab Filter Tampilan Join --}}
<ul class="nav nav-underline-custom border-bottom mb-4" id="joinFilterTabs">
    <li class="nav-item">
        <button type="button" class="nav-link active" data-target="all">Semua Join</button>
    </li>
    <li class="nav-item">
        <button type="button" class="nav-link" data-target="card-inner">1. Inner Join</button>
    </li>
    <li class="nav-item">
        <button type="button" class="nav-link" data-target="card-left">2. Left Join</button>
    </li>
    <li class="nav-item">
        <button type="button" class="nav-link" data-target="card-right">3. Right Join</button>
    </li>
</ul>

{{-- 3 KPI Pastel Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #6366f1;">
                        <i class="bi bi-intersect"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Hasil Inner Join</span>
                        <h3 class="fw-bold mb-0">{{ $innerJoinData->count() }} Baris</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #eef2ff; color: #4f46e5;">
                    Berpasangan
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card kpi-green h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #10b981;">
                        <i class="bi bi-align-start"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Hasil Left Join</span>
                        <h3 class="fw-bold mb-0">{{ $leftJoinData->count() }} Baris</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">
                    {{ $leftNullCount }} Data NULL
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card kpi-cyan h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #06b6d4;">
                        <i class="bi bi-align-end"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Hasil Right Join</span>
                        <h3 class="fw-bold mb-0">{{ $rightJoinData->count() }} Baris</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">
                    {{ $rightNullCount }} Data NULL
                </span>
            </div>
        </div>
    </div>
</div>

{{-- 1. INNER JOIN --}}
<div class="card overflow-hidden mb-4 join-card" id="card-inner">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 38px; height: 38px; background-color: #eef2ff; color: #4f46e5;">
                <i class="bi bi-intersect fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-dark">1. INNER JOIN <span class="badge rounded-pill ms-1 text-white" style="background-color: #4f46e5;">{{ $innerJoinData->count() }}</span></div>
                <small class="text-muted">Menampilkan transaksi yang memiliki pasangan data pelanggan yang valid</small>
            </div>
        </div>
        <span class="badge bg-light border font-monospace px-3 py-2" style="color: #4f46e5;">
            transaksis INNER JOIN pelanggans
        </span>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Transaksi</th>
                    <th>Nama Pelanggan</th>
                    <th>Email</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th class="pe-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($innerJoinData as $row)
                <tr>
                    <td class="ps-4 py-3">
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $row->kode_transaksi }}</span>
                    </td>
                    <td class="fw-semibold text-dark">{{ $row->nama_pelanggan }}</td>
                    <td class="text-muted small">
                        <i class="bi bi-envelope-fill me-1" style="color: #ec4899;"></i>{{ $row->email }}
                    </td>
                    <td class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d M Y') }}
                    </td>
                    <td class="fw-bold" style="color: #4f46e5;">
                        Rp {{ number_format($row->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="pe-4 text-center">
                        @if($row->status == 'lunas')
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">&bull; Lunas</span>
                        @elseif($row->status == 'pending')
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">&bull; Pending</span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #ffe4e6; color: #e11d48;">&bull; Batal</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada data Inner Join.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 2. LEFT JOIN --}}
<div class="card overflow-hidden mb-4 join-card" id="card-left">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 38px; height: 38px; background-color: #dcfce7; color: #15803d;">
                <i class="bi bi-align-start fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-dark">2. LEFT JOIN <span class="badge rounded-pill ms-1" style="background-color: #10b981;">{{ $leftJoinData->count() }}</span></div>
                <small class="text-muted">Menampilkan seluruh pelanggan (tabel kiri), termasuk yang belum pernah bertransaksi</small>
            </div>
        </div>
        <span class="badge bg-light border font-monospace px-3 py-2" style="color: #15803d;">
            pelanggans LEFT JOIN transaksis
        </span>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Pelanggan</th>
                    <th>No. Telepon</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th class="pe-4">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leftJoinData as $row)
                <tr style="{{ is_null($row->kode_transaksi) ? 'background-color: #fffbeb;' : '' }}">
                    <td class="ps-4 py-3 fw-semibold text-dark">{{ $row->nama_pelanggan }}</td>
                    <td class="text-muted small">
                        <i class="bi bi-whatsapp me-1" style="color: #16a34a;"></i>{{ $row->no_telepon }}
                    </td>
                    <td>
                        @if($row->kode_transaksi)
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $row->kode_transaksi }}</span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309; border: 1px solid #fcd34d;">
                                <i class="bi bi-exclamation-circle me-1"></i>NULL (Belum transaksi)
                            </span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d M Y') : '-' }}
                    </td>
                    <td class="pe-4 fw-bold" style="color: {{ $row->total_harga ? '#4f46e5' : '#94a3b8' }};">
                        {{ $row->total_harga ? 'Rp ' . number_format($row->total_harga, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Tidak ada data Left Join.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 3. RIGHT JOIN --}}
<div class="card overflow-hidden mb-4 join-card" id="card-right">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 38px; height: 38px; background-color: #e0f2fe; color: #0284c7;">
                <i class="bi bi-align-end fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-dark">3. RIGHT JOIN <span class="badge rounded-pill ms-1" style="background-color: #0284c7;">{{ $rightJoinData->count() }}</span></div>
                <small class="text-muted">Menampilkan seluruh produk (tabel kanan), termasuk produk yang belum pernah terjual</small>
            </div>
        </div>
        <span class="badge bg-light border font-monospace px-3 py-2" style="color: #0284c7;">
            detail_transaksis RIGHT JOIN produks
        </span>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Produk</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Stok</th>
                    <th>ID Transaksi</th>
                    <th class="text-center">Jumlah Terjual</th>
                    <th class="pe-4">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rightJoinData as $row)
                <tr style="{{ is_null($row->transaksi_id) ? 'background-color: #fffbeb;' : '' }}">
                    <td class="ps-4 py-3">
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $row->kode_produk }}</span>
                    </td>
                    <td class="fw-semibold text-dark">{{ $row->nama_produk }}</td>
                    <td class="text-center">
                        <span class="badge rounded-pill px-2 py-1" style="background-color: #eef2ff; color: #4f46e5;">
                            {{ $row->stok }} pcs
                        </span>
                    </td>
                    <td>
                        @if($row->transaksi_id)
                            <span class="badge bg-light text-primary border font-monospace">#{{ $row->transaksi_id }}</span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309; border: 1px solid #fcd34d;">
                                <i class="bi bi-exclamation-circle me-1"></i>NULL (Belum terjual)
                            </span>
                        @endif
                    </td>
                    <td class="text-center fw-medium">{{ $row->jumlah ?? 0 }}</td>
                    <td class="pe-4 fw-bold" style="color: {{ $row->subtotal ? '#4f46e5' : '#94a3b8' }};">
                        {{ $row->subtotal ? 'Rp ' . number_format($row->subtotal, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada data Right Join.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('#joinFilterTabs .nav-link').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('#joinFilterTabs .nav-link').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const target = this.dataset.target;
            document.querySelectorAll('.join-card').forEach(card => {
                if (target === 'all' || card.id === target) {
                    card.classList.remove('d-none');
                } else {
                    card.classList.add('d-none');
                }
            });
        });
    });
</script>
@endpush