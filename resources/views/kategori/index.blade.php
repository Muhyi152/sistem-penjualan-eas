@extends('layouts.app')
@section('title', 'Data Kategori')

@section('content')
{{-- Header Halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center shadow-sm"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff;">
            <i class="bi bi-tags-fill fs-5"></i>
        </div>
        <div>
            <h3 class="fw-bold mb-0">Data Kategori</h3>
            <p class="text-muted small mb-0">Kelola pengelompokan produk untuk memudahkan manajemen stok & penjualan.</p>
        </div>
    </div>
    <a href="{{ route('kategoris.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

{{-- 3 KPI Pastel Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #6366f1;">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Kategori</span>
                        <h3 class="fw-bold mb-0">{{ $totalKategoriAll }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #eef2ff; color: #4f46e5;">
                    Terdaftar
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card kpi-blue h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #0ea5e9;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Produk</span>
                        <h3 class="fw-bold mb-0">{{ $totalProdukTerkait }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #e0f2fe; color: #0284c7;">
                    Terkait
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card kpi-card kpi-green h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="kpi-circle shadow-sm" style="background-color: #10b981;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Kategori Aktif</span>
                        <h3 class="fw-bold mb-0">{{ $kategoriTerisiCount }}</h3>
                    </div>
                </div>
                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d;">
                    Ada Produk
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Kategori --}}
<div class="card overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold fs-6">Daftar Kategori</span>
            <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: #4f46e5;">
                {{ $kategoris->total() }} Data
            </span>
        </div>
        <div class="input-group input-group-sm" style="max-width: 260px;">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" id="filterKategori" class="form-control bg-light border-start-0" placeholder="Filter nama kategori...">
        </div>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelKategori">
            <thead>
                <tr>
                    <th class="ps-4" width="60">No</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="pe-4 text-end" width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $tagColors = [
                        ['bg' => '#eef2ff', 'text' => '#4f46e5'],
                        ['bg' => '#fce7f3', 'text' => '#db2777'],
                        ['bg' => '#dcfce7', 'text' => '#16a34a'],
                        ['bg' => '#ffedd5', 'text' => '#ea580c'],
                        ['bg' => '#e0f2fe', 'text' => '#0284c7'],
                    ];
                @endphp
                @forelse($kategoris as $i => $kategori)
                @php $color = $tagColors[$i % count($tagColors)]; @endphp
                <tr>
                    <td class="ps-4 text-muted fw-medium">{{ $kategoris->firstItem() + $i }}</td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 38px; height: 38px; background-color: {{ $color['bg'] }}; color: {{ $color['text'] }};">
                                <i class="bi bi-tag-fill"></i>
                            </div>
                            <span class="fw-semibold text-dark nama-kategori">{{ $kategori->nama_kategori }}</span>
                        </div>
                    </td>
                    <td class="text-muted small" style="max-width: 360px;">
                        {{ $kategori->deskripsi ?? 'Tidak ada deskripsi' }}
                    </td>
                    <td class="text-center">
                        @if($kategori->produks_count > 0)
                            <span class="badge rounded-pill badge-produk-count px-3 py-2 fw-semibold">
                                <i class="bi bi-box-seam me-1"></i>{{ $kategori->produks_count }} Produk
                            </span>
                        @else
                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">
                                0 Produk
                            </span>
                        @endif
                    </td>
                    <td class="pe-4 text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('kategoris.edit', $kategori) }}" class="btn-icon-edit" title="Edit Kategori">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form action="{{ route('kategoris.destroy', $kategori) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori {{ $kategori->nama_kategori }}? Semua produk di kategori ini juga akan terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon-delete" title="Hapus Kategori">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kategoris->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $kategoris->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('filterKategori').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#tabelKategori tbody tr').forEach(row => {
            const nama = row.querySelector('.nama-kategori');
            if (!nama) return;
            row.style.display = nama.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush