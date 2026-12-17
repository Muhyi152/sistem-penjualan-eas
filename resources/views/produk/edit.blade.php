@extends('layouts.app')
@section('title', 'Edit Produk')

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
                     style="width: 34px; height: 34px; background-color: #fef3c7; color: #b45309;">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <span class="fw-bold">Edit Produk: {{ $produk->nama_produk }}</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('produks.update', $produk) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kode Produk <span class="text-danger">*</span></label>
                            <input type="text" name="kode_produk" class="form-control @error('kode_produk') is-invalid @enderror"
                                   value="{{ old('kode_produk', $produk->kode_produk) }}">
                            @error('kode_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id', $produk->kategori_id) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror"
                               value="{{ old('nama_produk', $produk->nama_produk) }}">
                        @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                       value="{{ old('harga', $produk->harga) }}">
                                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                   value="{{ old('stok', $produk->stok) }}">
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ganti Gambar (Opsional, Max 2MB)</label>
                        <input type="file" name="gambar" accept="image/png, image/jpeg"
                               class="form-control @error('gambar') is-invalid @enderror" onchange="previewGambar(event)">
                        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        <div class="mt-3 d-flex align-items-center gap-3 flex-wrap">
                            @if($produk->gambar)
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="rounded-3 border" style="height: 110px;">
                                    <div class="small text-muted mt-1">Gambar saat ini</div>
                                </div>
                            @endif
                            <div id="preview-wrapper" class="d-none text-center">
                                <img id="preview-img" src="#" class="rounded-3 border border-primary" style="height: 110px;">
                                <div class="small text-primary mt-1">Preview gambar baru</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('produks.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Update Produk
                        </button>
                    </div>
                </form>

                @if($produk->gambar)
                    <hr class="my-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Ingin menghapus gambar produk tanpa menggantinya?</span>
                        <form action="{{ route('produks.hapus-gambar', $produk) }}" method="POST"
                              onsubmit="return confirm('Hapus gambar produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-action-delete">
                                <i class="bi bi-trash3 me-1"></i> Hapus Gambar Saat Ini
                            </button>
                        </form>
                    </div>
                @endif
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