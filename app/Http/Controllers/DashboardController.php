<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $totalPelanggan = Pelanggan::count();
        $totalTransaksi = Transaksi::count();
        $totalOmzet = Transaksi::where('status', 'lunas')->sum('total_harga');

        // 5 Transaksi Terbaru & 5 Produk Terbaru (untuk Tab di bawah)
        $transaksiTerbaru = Transaksi::with('pelanggan')->latest()->take(5)->get();
        $produkTerbaru = Produk::with('kategori')->latest()->take(5)->get();

        // Top Pelanggan (berdasarkan total belanja lunas)
        $topPelanggans = Pelanggan::withCount('transaksis')
            ->withSum(['transaksis as total_belanja' => function ($q) {
                $q->where('status', 'lunas');
            }], 'total_harga')
            ->orderByDesc('total_belanja')
            ->take(5)
            ->get();

        // Data Grafik 1: Statistik Penjualan Harian (Line Chart)
        $salesData = Transaksi::select('tanggal_transaksi', DB::raw('SUM(total_harga) as total'))
            ->where('status', '!=', 'batal')
            ->groupBy('tanggal_transaksi')
            ->orderBy('tanggal_transaksi', 'asc')
            ->take(10)
            ->get();

        $chartTanggalLabels = $salesData->pluck('tanggal_transaksi')->map(function ($tgl) {
            return \Carbon\Carbon::parse($tgl)->format('d M');
        });
        $chartTanggalTotals = $salesData->pluck('total');

        // Data Grafik 2: Jumlah Produk per Kategori (Bar Chart)
        $kategoriStats = Kategori::withCount('produks')->get();
        $chartKategoriLabels = $kategoriStats->pluck('nama_kategori');
        $chartKategoriCounts = $kategoriStats->pluck('produks_count');

        // Data Grafik 3: Status Transaksi (Donut Chart)
        $statusLunas = Transaksi::where('status', 'lunas')->count();
        $statusPending = Transaksi::where('status', 'pending')->count();
        $statusBatal = Transaksi::where('status', 'batal')->count();

        return view('dashboard', compact(
            'totalKategori', 'totalProduk', 'totalStok', 'totalPelanggan',
            'totalTransaksi', 'totalOmzet', 'transaksiTerbaru', 'produkTerbaru',
            'topPelanggans', 'chartTanggalLabels', 'chartTanggalTotals',
            'chartKategoriLabels', 'chartKategoriCounts',
            'statusLunas', 'statusPending', 'statusBatal'
        ));
    }
}