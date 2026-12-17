@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="{{ route('produks.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 34px; height: 34px; background-color: #dbeafe; color: #2563eb;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <span class="fw-bold">Tambah Produk Baru</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('produks.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kode Produk <span class="text-danger">*</span></label>
                            <input type="text" name="kode_produk" class="form-control @error('kode_produk') is-invalid @enderror"
                                   placeholder="Contoh: PRD-007" value="{{ old('kode_produk') }}">
                            @error('kode_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror"
                               placeholder="Masukkan nama produk" value="{{ old('nama_produk') }}">
                        @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                       placeholder="0" value="{{ old('harga') }}">
                                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                   placeholder="0" value="{{ old('stok') }}">
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Gambar Produk (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="gambar" accept="image/png, image/jpeg"
                               class="form-control @error('gambar') is-invalid @enderror" onchange="previewGambar(event)">
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <div id="preview-wrapper" class="mt-3 d-none">
                            <img id="preview-img" src="#" class="rounded-3 border" style="max-height: 140px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat produk...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('produks.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewGambar(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('preview-wrapper');
        const img = document.getElementById('preview-img');
        if (file) {
            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('d-none');
        } else {
            wrapper.classList.add('d-none');
        }
    }
</script>
@endpush