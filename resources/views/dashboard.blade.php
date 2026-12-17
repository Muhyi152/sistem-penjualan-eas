@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .kpi-card {
        border: 1px solid rgba(15, 23, 42, 0.05);
        border-radius: 0.9rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }
    .kpi-cyan   { background: linear-gradient(135deg, #ecfeff 0%, #ffffff 100%); }
    .kpi-purple { background: linear-gradient(135deg, #f5f3ff 0%, #ffffff 100%); }
    .kpi-blue   { background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); }
    .kpi-green  { background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); }
    .kpi-rose   { background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%); }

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
    .dash-tabs .nav-link {
        color: #64748b;
        font-weight: 600;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 0.85rem 1rem;
    }
    .dash-tabs .nav-link.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
        background: transparent;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Ringkasan performa penjualan & manajemen inventori real-time</small>
    </div>
    <div class="text-muted small">
        <i class="bi bi-house-door me-1"></i> Dashboard &rsaquo; <span class="text-dark fw-medium">Penjualan</span>
    </div>
</div>

{{-- Row 1: 5 KPI Cards Pastel Gradient --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
    <div class="col">
        <div class="card kpi-card kpi-cyan h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-medium">Total Kategori</small>
                        <h3 class="fw-bold mt-1 mb-2">{{ $totalKategori }}</h3>
                    </div>
                    <div class="kpi-circle" style="background-color: #06b6d4;"><i class="bi bi-tags-fill"></i></div>
                </div>
                <small class="text-success fw-medium"><i class="bi bi-check-circle-fill me-1"></i>Kategori aktif</small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card kpi-card kpi-purple h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-medium">Total Produk</small>
                        <h3 class="fw-bold mt-1 mb-2">{{ $totalProduk }}</h3>
                    </div>
                    <div class="kpi-circle" style="background-color: #8b5cf6;"><i class="bi bi-box-seam-fill"></i></div>
                </div>
                <small class="text-muted"><strong class="text-dark">{{ $totalStok }}</strong> total unit stok</small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card kpi-card kpi-blue h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-medium">Total Pelanggan</small>
                        <h3 class="fw-bold mt-1 mb-2">{{ $totalPelanggan }}</h3>
                    </div>
                    <div class="kpi-circle" style="background-color: #3b82f6;"><i class="bi bi-people-fill"></i></div>
                </div>
                <small class="text-primary fw-medium">Terdaftar di sistem</small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card kpi-card kpi-green h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-medium">Omzet Lunas</small>
                        <h4 class="fw-bold mt-1 mb-2">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h4>
                    </div>
                    <div class="kpi-circle" style="background-color: #10b981;"><i class="bi bi-wallet2"></i></div>
                </div>
                <small class="text-success fw-medium">{{ $statusLunas }} transaksi lunas</small>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card kpi-card kpi-rose h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-medium">Total Transaksi</small>
                        <h3 class="fw-bold mt-1 mb-2">{{ $totalTransaksi }}</h3>
                    </div>
                    <div class="kpi-circle" style="background-color: #ef4444;"><i class="bi bi-receipt"></i></div>
                </div>
                <small class="text-warning fw-medium">{{ $statusPending }} masih pending</small>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: 3 Charts --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">Statistik Penjualan</div>
                    <h5 class="fw-bold text-primary mb-0 mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h5>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Aktif</span>
            </div>
            <div class="card-body">
                <canvas id="salesLineChart" height="175"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold">Produk per Kategori</div>
            <div class="card-body">
                <canvas id="kategoriBarChart" height="190"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold">Status Transaksi</div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <div style="max-width: 190px; width: 100%;">
                    <canvas id="statusDonutChart"></canvas>
                </div>
                <div class="d-flex justify-content-center gap-3 mt-3 small">
                    <span><i class="bi bi-circle-fill text-primary me-1"></i>Lunas: {{ $statusLunas }}</span>
                    <span><i class="bi bi-circle-fill text-warning me-1"></i>Pending: {{ $statusPending }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row 3: Tabbed Table & Top Pelanggan --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100 overflow-hidden">
            <div class="card-header bg-white py-0 d-flex justify-content-between align-items-center">
                <ul class="nav dash-tabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-transaksi" type="button">
                            Transaksi Terbaru <span class="badge bg-primary ms-1">{{ $transaksiTerbaru->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-produk" type="button">
                            Produk Terbaru <span class="badge bg-secondary ms-1">{{ $produkTerbaru->count() }}</span>
                        </button>
                    </li>
                </ul>
                <a href="{{ route('transaksis.index') }}" class="text-decoration-none small fw-semibold">
                    View All <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade show active table-responsive" id="tab-transaksi">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $trx)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                             style="width: 34px; height: 34px; background-color: #dbeafe; color: #2563eb;">
                                            {{ strtoupper(substr($trx->pelanggan->nama_pelanggan, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $trx->pelanggan->nama_pelanggan }}</div>
                                            <small class="text-muted">
                                                <a href="{{ route('transaksis.show', $trx) }}" class="text-decoration-none">{{ $trx->kode_transaksi }}</a>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted small">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y') }}</td>
                                <td class="fw-semibold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td class="pe-4">
                                    <span class="badge rounded-pill px-3 py-1"
                                          style="background-color: {{ $trx->status == 'lunas' ? '#dcfce7' : '#fef3c7' }}; color: {{ $trx->status == 'lunas' ? '#15803d' : '#b45309' }};">
                                        {{ ucfirst($trx->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="tab-pane fade table-responsive" id="tab-produk">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="pe-4">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produkTerbaru as $prd)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $prd->nama_produk }}</td>
                                <td><span class="badge badge-produk-count rounded-pill px-2">{{ $prd->kategori->nama_kategori }}</span></td>
                                <td>Rp {{ number_format($prd->harga, 0, ',', '.') }}</td>
                                <td class="pe-4">{{ $prd->stok }} pcs</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Top Pelanggan</span>
                <a href="{{ route('pelanggans.index') }}" class="text-decoration-none small fw-semibold">
                    View All <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="card-body">
                @foreach($topPelanggans as $tp)
                <div class="d-flex justify-content-between align-items-center {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                             style="width: 38px; height: 38px; background-color: #f1f5f9; color: #334155;">
                            {{ strtoupper(substr($tp->nama_pelanggan, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold text-dark small">{{ $tp->nama_pelanggan }}</div>
                            <small class="text-muted">{{ $tp->transaksis_count }} Transaksi</small>
                        </div>
                    </div>
                    <span class="fw-bold text-dark small">
                        Rp {{ number_format($tp->total_belanja ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // 1. Sales Line Chart
    const salesCtx = document.getElementById('salesLineChart').getContext('2d');
    const gradient = salesCtx.createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0, 'rgba(59, 130, 246, 0.25)');
    gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: @json($chartTanggalLabels),
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: @json($chartTanggalTotals),
                borderColor: '#3b82f6',
                backgroundColor: gradient,
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
                pointRadius: 3
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Kategori Bar Chart
    new Chart(document.getElementById('kategoriBarChart'), {
        type: 'bar',
        data: {
            labels: @json($chartKategoriLabels),
            datasets: [{
                label: 'Jumlah Produk',
                data: @json($chartKategoriCounts),
                backgroundColor: '#93c5fd',
                hoverBackgroundColor: '#3b82f6',
                borderRadius: 6,
                barThickness: 22
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 3. Status Donut Chart
    new Chart(document.getElementById('statusDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Pending', 'Batal'],
            datasets: [{
                data: [{{ $statusLunas }}, {{ $statusPending }}, {{ $statusBatal }}],
                backgroundColor: ['#3b82f6', '#f59e0b', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '72%',
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush