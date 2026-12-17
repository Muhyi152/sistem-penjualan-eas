<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori (5 record)
        $kategoris = [
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik rumah tangga dan kantor'],
            ['nama_kategori' => 'Pakaian', 'deskripsi' => 'Baju, celana, dan jaket'],
            ['nama_kategori' => 'Makanan & Minuman', 'deskripsi' => 'Produk konsumsi harian'],
            ['nama_kategori' => 'Alat Tulis', 'deskripsi' => 'Keperluan sekolah dan perkantoran'],
            ['nama_kategori' => 'Aksesoris', 'deskripsi' => 'Jam tangan, tas, dan pelengkap gaya'],
        ];
        foreach ($kategoris as $k) {
            Kategori::create($k);
        }

        // 2. Produk (6 record - Produk ke-6 sengaja belum ada di detail transaksi untuk demo Right Join)
        $produks = [
            ['kategori_id' => 1, 'kode_produk' => 'PRD-001', 'nama_produk' => 'Mouse Wireless Logitech', 'harga' => 185000, 'stok' => 25, 'deskripsi' => 'Mouse ergonomis tanpa kabel'],
            ['kategori_id' => 1, 'kode_produk' => 'PRD-002', 'nama_produk' => 'Keyboard Mechanical RGB', 'harga' => 450000, 'stok' => 15, 'deskripsi' => 'Keyboard switch blue'],
            ['kategori_id' => 2, 'kode_produk' => 'PRD-003', 'nama_produk' => 'Kaos Polos Cotton Combed', 'harga' => 75000, 'stok' => 50, 'deskripsi' => 'Kaos bahan adem ukuran L'],
            ['kategori_id' => 3, 'kode_produk' => 'PRD-004', 'nama_produk' => 'Kopi Arabika Gayo 250g', 'harga' => 95000, 'stok' => 40, 'deskripsi' => 'Biji kopi pilihan'],
            ['kategori_id' => 4, 'kode_produk' => 'PRD-005', 'nama_produk' => 'Buku Catatan Hardcover', 'harga' => 45000, 'stok' => 60, 'deskripsi' => 'Buku catatan A5 200 halaman'],
            ['kategori_id' => 5, 'kode_produk' => 'PRD-006', 'nama_produk' => 'Tas Ransel Laptop', 'harga' => 320000, 'stok' => 12, 'deskripsi' => 'Muat laptop hingga 15 inch (Belum pernah terjual)'],
        ];
        foreach ($produks as $p) {
            Produk::create($p);
        }

        // 3. Pelanggan (6 record - Pelanggan ke-6 sengaja belum punya transaksi untuk demo Left Join)
        $pelanggans = [
            ['nama_pelanggan' => 'Andi Pratama', 'email' => 'andi@example.com', 'no_telepon' => '081234567801', 'alamat' => 'Jl. Merdeka No. 10, Surabaya'],
            ['nama_pelanggan' => 'Budi Santoso', 'email' => 'budi@example.com', 'no_telepon' => '081234567802', 'alamat' => 'Jl. Ahmad Yani No. 25, Sidoarjo'],
            ['nama_pelanggan' => 'Citra Lestari', 'email' => 'citra@example.com', 'no_telepon' => '081234567803', 'alamat' => 'Jl. Diponegoro No. 5, Malang'],
            ['nama_pelanggan' => 'Dewi Anggraini', 'email' => 'dewi@example.com', 'no_telepon' => '081234567804', 'alamat' => 'Jl. Sudirman No. 88, Gresik'],
            ['nama_pelanggan' => 'Eko Wijaya', 'email' => 'eko@example.com', 'no_telepon' => '081234567805', 'alamat' => 'Jl. Pahlawan No. 14, Mojokerto'],
            ['nama_pelanggan' => 'Fajar Nugroho', 'email' => 'fajar@example.com', 'no_telepon' => '081234567806', 'alamat' => 'Jl. Basuki Rahmat No. 3, Surabaya'],
        ];
        foreach ($pelanggans as $pl) {
            Pelanggan::create($pl);
        }

        // 4. Transaksi (5 record) & 5. Detail Transaksi (5+ record)
        $dataTransaksi = [
            ['pelanggan_id' => 1, 'kode_transaksi' => 'TRX-20261201', 'tanggal_transaksi' => '2026-12-01', 'status' => 'lunas', 'items' => [
                ['produk_id' => 1, 'jumlah' => 2, 'harga_satuan' => 185000],
            ]],
            ['pelanggan_id' => 2, 'kode_transaksi' => 'TRX-20261202', 'tanggal_transaksi' => '2026-12-02', 'status' => 'lunas', 'items' => [
                ['produk_id' => 2, 'jumlah' => 1, 'harga_satuan' => 450000],
                ['produk_id' => 3, 'jumlah' => 2, 'harga_satuan' => 75000],
            ]],
            ['pelanggan_id' => 3, 'kode_transaksi' => 'TRX-20261203', 'tanggal_transaksi' => '2026-12-03', 'status' => 'pending', 'items' => [
                ['produk_id' => 4, 'jumlah' => 3, 'harga_satuan' => 95000],
            ]],
            ['pelanggan_id' => 4, 'kode_transaksi' => 'TRX-20261204', 'tanggal_transaksi' => '2026-12-04', 'status' => 'lunas', 'items' => [
                ['produk_id' => 5, 'jumlah' => 4, 'harga_satuan' => 45000],
            ]],
            ['pelanggan_id' => 5, 'kode_transaksi' => 'TRX-20261205', 'tanggal_transaksi' => '2026-12-05', 'status' => 'lunas', 'items' => [
                ['produk_id' => 1, 'jumlah' => 1, 'harga_satuan' => 185000],
                ['produk_id' => 5, 'jumlah' => 2, 'harga_satuan' => 45000],
            ]],
        ];

        foreach ($dataTransaksi as $trx) {
            $total = 0;
            foreach ($trx['items'] as $item) {
                $total += $item['jumlah'] * $item['harga_satuan'];
            }

            $transaksi = Transaksi::create([
                'pelanggan_id' => $trx['pelanggan_id'],
                'kode_transaksi' => $trx['kode_transaksi'],
                'tanggal_transaksi' => $trx['tanggal_transaksi'],
                'total_harga' => $total,
                'status' => $trx['status'],
            ]);

            foreach ($trx['items'] as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['jumlah'] * $item['harga_satuan'],
                ]);
            }
        }
    }
}