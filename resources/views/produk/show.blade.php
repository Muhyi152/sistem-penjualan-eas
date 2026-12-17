@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <a href="{{ route('produks.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
            </a>
            <a href="{{ route('produks.edit', $produk) }}" class="btn btn-sm btn-action-edit px-3">
                <i class="bi bi-pencil-square me-1"></i> Edit Produk
            </a>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-5 text-center">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded-3 border shadow-sm">
                        @else
                            <div class="p-5 bg-light border rounded-3 text-muted">
                                <i class="bi bi-image fs-1 d-block mb-2 opacity-50"></i>
                                <span class="small">Belum ada gambar</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-light text-dark border font-monospace">{{ $produk->kode_produk }}</span>
                            <span class="badge rounded-pill badge-produk-count px-3 py-1 fw-semibold">{{ $produk->kategori->nama_kategori }}</span>
                        </div>
                        <h3 class="fw-bold mb-2">{{ $produk->nama_produk }}</h3>
                        <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Ketersediaan Stok</span>
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                  style="background-color: #dcfce7; color: #15803d; border: 1px solid #86efac;">
                                Tersedia: {{ $produk->stok }} pcs
                            </span>
                        </div>

                        <div>
                            <span class="text-muted small d-block mb-1">Deskripsi Produk</span>
                            <p class="text-secondary mb-0">{{ $produk->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection