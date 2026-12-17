@extends('layouts.app')
@section('title', 'Buat Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mb-3">
            <a href="{{ route('transaksis.index') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Transaksi
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 34px; height: 34px; background-color: #dbeafe; color: #2563eb;">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <span class="fw-bold">Buat Transaksi Penjualan Baru</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('transaksis.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Kode Transaksi</label>
                            <input type="text" name="kode_transaksi" class="form-control bg-light font-monospace"
                                   value="{{ old('kode_transaksi', $kodeOtomatis) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Pelanggan <span class="text-danger">*</span></label>
                            <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $pl)
                                    <option value="{{ $pl->id }}" {{ old('pelanggan_id') == $pl->id ? 'selected' : '' }}>
                                        {{ $pl->nama_pelanggan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Tanggal</label>
                            <input type="date" name="tanggal_transaksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold small">Status</label>
                            <select name="status" class="form-select">
                                <option value="lunas">Lunas</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>

                    <div class="border rounded-3 p-3 bg-light mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-1 text-primary"></i> Daftar Item Produk</h6>
                            <button type="button" id="tambah-baris" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Item
                            </button>
                        </div>

                        <div id="daftar-item">
                            <div class="row g-2 mb-2 align-items-center item-row bg-white p-2 rounded-3 border mx-0">
                                <div class="col-md-6">
                                    <select name="produk_id[]" class="form-select form-select-sm select-produk" required>
                                        <option value="" data-harga="0">-- Pilih Produk --</option>
                                        @foreach($produks as $p)
                                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
                                                {{ $p->nama_produk }} — Rp {{ number_format($p->harga,0,',','.') }} (Stok: {{ $p->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="jumlah[]" class="form-control form-control-sm input-qty" min="1" value="1" placeholder="Qty" required>
                                </div>
                                <div class="col-md-3 text-md-end fw-semibold text-dark small row-subtotal">
                                    Rp 0
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-action-delete hapus-baris w-100" title="Hapus Baris">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center mt-3 pt-3 border-top">
                            <span class="text-muted me-3">Estimasi Total:</span>
                            <h4 class="fw-bold text-primary mb-0" id="grand-total">Rp 0</h4>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksis.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i> Simpan Transaksi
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
    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.select-produk');
            const harga = parseInt(select.options[select.selectedIndex]?.dataset.harga || 0);
            const qty = parseInt(row.querySelector('.input-qty').value || 0);
            const subtotal = harga * qty;
            row.querySelector('.row-subtotal').textContent = formatRupiah(subtotal);
            grandTotal += subtotal;
        });
        document.getElementById('grand-total').textContent = formatRupiah(grandTotal);
    }

    document.getElementById('tambah-baris').addEventListener('click', function () {
        const container = document.getElementById('daftar-item');
        const firstRow = container.querySelector('.item-row');
        const clone = firstRow.cloneNode(true);
        clone.querySelector('.select-produk').value = '';
        clone.querySelector('.input-qty').value = 1;
        clone.querySelector('.row-subtotal').textContent = 'Rp 0';
        container.appendChild(clone);
    });

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('select-produk') || e.target.classList.contains('input-qty')) {
            hitungTotal();
        }
    });

    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-qty')) {
            hitungTotal();
        }
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.hapus-baris');
        if (btn) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                btn.closest('.item-row').remove();
                hitungTotal();
            }
        }
    });
</script>
@endpush