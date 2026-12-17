@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
            <i class="bi bi-people-fill fs-5"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-0">Data Pelanggan</h3>
            <p class="text-muted small mb-0">Kelola seluruh data pelanggan yang terdaftar di sistem penjualan.</p>
        </div>
    </div>
    <a href="{{ route('pelanggans.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </a>
</div>

{{-- 4 KPI Pastel Cards (Seperti Referensi Pelanggan) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-rose h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #ec4899;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Pelanggan</span>
                        <h3 class="fw-bold mb-0">{{ $totalPelangganAll }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                    <i class="bi bi-arrow-up-short"></i> 100%
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-blue h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #3b82f6;">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Pelanggan Aktif</span>
                        <h3 class="fw-bold mb-0">{{ $pelangganAktifCount }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                    Bertransaksi
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-amber h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #f97316;">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Pelanggan Baru</span>
                        <h3 class="fw-bold mb-0">{{ $pelangganBaruBulanIni }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                    30 Hari
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #8b5cf6;">
                        <i class="bi bi-person-dash-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Belum Transaksi</span>
                        <h3 class="fw-bold mb-0">{{ $pelangganBelumTrxCount }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #ffe4e6; color: #e11d48;">
                    Prospek
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Pelanggan Card --}}
<div class="card overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-6">Daftar Pelanggan</span>
            <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: #4f46e5;">
                {{ $pelanggans->total() }} Data
            </span>
        </div>

        <form action="{{ route('pelanggans.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="status_filter" onchange="this.form.submit()" class="form-select form-select-sm bg-light" style="width: 170px;">
                <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Aktif (Bertransaksi)</option>
                <option value="baru" {{ $statusFilter === 'baru' ? 'selected' : '' }}>Belum Transaksi</option>
            </select>

            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control bg-light border-start-0"
                       placeholder="Cari pelanggan..." value="{{ $search }}">
            </div>

            @if($search || $statusFilter !== 'semua')
                <a href="{{ route('pelanggans.index') }}" class="btn btn-light border btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="55">No</th>
                    <th>Pelanggan</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th class="text-center">Status</th>
                    <th>Tanggal Daftar</th>
                    <th class="pe-4 text-end" width="110">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $avatarColors = [
                        ['bg' => '#fce7f3', 'text' => '#db2777'],
                        ['bg' => '#dbeafe', 'text' => '#2563eb'],
                        ['bg' => '#dcfce7', 'text' => '#16a34a'],
                        ['bg' => '#ffedd5', 'text' => '#ea580c'],
                        ['bg' => '#f3e8ff', 'text' => '#9333ea'],
                    ];
                @endphp
                @forelse($pelanggans as $i => $p)
                @php $color = $avatarColors[$i % count($avatarColors)]; @endphp
                <tr>
                    <td class="ps-4 text-muted fw-medium">{{ $pelanggans->firstItem() + $i }}</td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                 style="width: 38px; height: 38px; background-color: {{ $color['bg'] }}; color: {{ $color['text'] }};">
                                {{ strtoupper(substr($p->nama_pelanggan, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark">{{ $p->nama_pelanggan }}</div>
                                <small class="text-muted">{{ '@' . \Illuminate\Support\Str::slug($p->nama_pelanggan, '') }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="small text-dark">
                            <i class="bi bi-envelope-fill me-1" style="color: #ec4899;"></i>{{ $p->email }}
                        </span>
                    </td>
                    <td>
                        <span class="small text-dark">
                            <i class="bi bi-whatsapp me-1" style="color: #16a34a;"></i>{{ $p->no_telepon }}
                        </span>
                    </td>
                    <td class="small text-muted" style="max-width: 240px;">
                        <i class="bi bi-geo-alt-fill me-1" style="color: #f43f5e;"></i>{{ $p->alamat }}
                    </td>
                    <td class="text-center">
                        @if($p->transaksis_count > 0)
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                                Aktif
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #ffedd5; color: #ea580c;">
                                Baru
                            </span>
                        @endif
                    </td>
                    <td class="small text-muted">
                        <i class="bi bi-calendar3 me-1"></i>{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('pelanggans.edit', $p) }}" class="btn-icon-edit" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('pelanggans.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan {{ $p->nama_pelanggan }}?')">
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
                    <td colspan="8" class="text-center py-5 text-muted">Data pelanggan tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pelanggans->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $pelanggans->links() }}
    </div>
    @endif
</div>
@endsection