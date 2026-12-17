<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $transaksis = Transaksi::with('pelanggan')
            ->when($search, function ($query, $search) {
                $query->where('kode_transaksi', 'like', "%{$search}%")
                      ->orWhereHas('pelanggan', function ($q) use ($search) {
                          $q->where('nama_pelanggan', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $totalNilaiTransaksi = Transaksi::sum('total_harga');
        $totalLunas = Transaksi::where('status', 'lunas')->sum('total_harga');
        $totalPending = Transaksi::where('status', 'pending')->sum('total_harga');
        $jumlahTransaksi = Transaksi::count();

        return view('transaksi.index', compact(
            'transaksis', 'search',
            'totalNilaiTransaksi', 'totalLunas', 'totalPending', 'jumlahTransaksi'
        ));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produks = Produk::where('stok', '>', 0)->get();
        $kodeOtomatis = 'TRX-' . date('YmdHis');

        return view('transaksi.create', compact('pelanggans', 'produks', 'kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'      => 'required|exists:pelanggans,id',
            'kode_transaksi'    => 'required|string|unique:transaksis,kode_transaksi',
            'tanggal_transaksi' => 'required|date',
            'status'            => 'required|in:pending,lunas,batal',
            'produk_id'         => 'required|array|min:1',
            'produk_id.*'       => 'required|exists:produks,id',
            'jumlah'            => 'required|array|min:1',
            'jumlah.*'          => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalHarga = 0;

                $transaksi = Transaksi::create([
                    'pelanggan_id'      => $request->pelanggan_id,
                    'kode_transaksi'    => $request->kode_transaksi,
                    'tanggal_transaksi' => $request->tanggal_transaksi,
                    'total_harga'       => 0,
                    'status'            => $request->status,
                ]);

                foreach ($request->produk_id as $index => $produkId) {
                    $produk = Produk::lockForUpdate()->findOrFail($produkId);
                    $qty = (int) $request->jumlah[$index];

                    if ($produk->stok < $qty) {
                        throw new \Exception("Stok produk {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok}).");
                    }

                    $subtotal = $produk->harga * $qty;
                    $totalHarga += $subtotal;

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id'    => $produk->id,
                        'jumlah'       => $qty,
                        'harga_satuan' => $produk->harga,
                        'subtotal'     => $subtotal,
                    ]);

                    $produk->decrement('stok', $qty);
                }

                $transaksi->update(['total_harga' => $totalHarga]);
            });

            return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pelanggan', 'detailTransaksis.produk']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,lunas,batal',
        ]);

        $transaksi->update($validated);
        return redirect()->route('transaksis.show', $transaksi)->with('success', 'Status transaksi diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            // Kembalikan stok produk saat transaksi dihapus
            foreach ($transaksi->detailTransaksis as $detail) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
            $transaksi->delete();
        });

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }
}