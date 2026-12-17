@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
            <i class="bi bi-receipt-cutoff fs-5"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-0">Data Transaksi</h3>
            <p class="text-muted small mb-0">Pantau riwayat pembayaran, status transaksi, dan cetak nota penjualan.</p>
        </div>
    </div>
    <a href="{{ route('transaksis.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
    </a>
</div>

{{-- 4 KPI Pastel Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-circle shadow-sm" style="background-color: #6366f1;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Transaksi</span>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalNilaiTransaksi, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-green h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-circle shadow-sm" style="background-color: #10b981;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Transaksi Lunas</span>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalLunas, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-amber h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-circle shadow-sm" style="background-color: #f59e0b;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Menunggu (Pending)</span>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalPending, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-cyan h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-circle shadow-sm" style="background-color: #06b6d4;">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Jumlah Transaksi</span>
                    <h4 class="fw-bold mb-0">{{ $jumlahTransaksi }} Trx</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Riwayat Transaksi --}}
<div class="card overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-6">Riwayat Transaksi</span>
            <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: #4f46e5;">
                {{ $transaksis->total() }} Data
            </span>
        </div>

        <form action="{{ route('transaksis.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <div class="input-group input-group-sm" style="width: 260px;">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control bg-light border-start-0"
                       placeholder="Cari kode atau pelanggan..." value="{{ $search }}">
            </div>
            <button type="submit" class="btn btn-primary btn-sm px-3">Cari</button>
            @if($search)
                <a href="{{ route('transaksis.index') }}" class="btn btn-light border btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th class="text-center">Status</th>
                    <th class="pe-4 text-end" width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                <tr>
                    <td class="ps-4 py-3">
                        <a href="{{ route('transaksis.show', $trx) }}" class="text-decoration-none text-dark fw-semibold d-inline-flex align-items-center gap-2">
                            <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                                  style="width: 34px; height: 34px; background-color: #eef2ff; color: #4f46e5;">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <span class="font-monospace">{{ $trx->kode_transaksi }}</span>
                        </a>
                    </td>
                    <td class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y') }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                 style="width: 32px; height: 32px; font-size: 0.8rem; background-color: #dbeafe; color: #2563eb;">
                                {{ strtoupper(substr($trx->pelanggan->nama_pelanggan, 0, 1)) }}
                            </div>
                            <span class="fw-medium text-dark">{{ $trx->pelanggan->nama_pelanggan }}</span>
                        </div>
                    </td>
                    <td class="fw-bold" style="color: #4f46e5;">
                        Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($trx->status == 'lunas')
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                                &bull; Lunas
                            </span>
                        @elseif($trx->status == 'pending')
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309;">
                                &bull; Pending
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #ffe4e6; color: #e11d48;">
                                &bull; Batal
                            </span>
                        @endif
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('transaksis.show', $trx) }}" class="btn-icon-view" title="Detail Nota">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <form action="{{ route('transaksis.destroy', $trx) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus transaksi {{ $trx->kode_transaksi }} dan kembalikan stok?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon-delete" title="Hapus Transaksi">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transaksis->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $transaksis->links() }}
    </div>
    @endif
</div>
@endsection