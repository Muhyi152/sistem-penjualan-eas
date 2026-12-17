<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        // 1. INNER JOIN: Menampilkan transaksi yang berelasi valid dengan pelanggan
        $innerJoinData = DB::table('transaksis')
            ->join('pelanggans', 'transaksis.pelanggan_id', '=', 'pelanggans.id')
            ->select(
                'transaksis.kode_transaksi',
                'transaksis.tanggal_transaksi',
                'transaksis.total_harga',
                'transaksis.status',
                'pelanggans.nama_pelanggan',
                'pelanggans.email'
            )
            ->orderBy('transaksis.tanggal_transaksi', 'desc')
            ->get();

        // 2. LEFT JOIN: Menampilkan SEMUA pelanggan beserta riwayat transaksinya (yang belum transaksi tampil NULL)
        $leftJoinData = DB::table('pelanggans')
            ->leftJoin('transaksis', 'pelanggans.id', '=', 'transaksis.pelanggan_id')
            ->select(
                'pelanggans.nama_pelanggan',
                'pelanggans.no_telepon',
                'transaksis.kode_transaksi',
                'transaksis.tanggal_transaksi',
                'transaksis.total_harga'
            )
            ->orderBy('pelanggans.id', 'asc')
            ->get();

        // 3. RIGHT JOIN: Menampilkan SEMUA produk beserta detail penjualannya (produk belum terjual tampil NULL)
        $rightJoinData = DB::table('detail_transaksis')
            ->rightJoin('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->select(
                'produks.kode_produk',
                'produks.nama_produk',
                'produks.stok',
                'detail_transaksis.transaksi_id',
                'detail_transaksis.jumlah',
                'detail_transaksis.subtotal'
            )
            ->orderBy('produks.id', 'asc')
            ->get();

        return view('laporan.index', compact('innerJoinData', 'leftJoinData', 'rightJoinData'));
    }
}