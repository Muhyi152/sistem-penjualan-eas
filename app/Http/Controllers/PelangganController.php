<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status_filter', 'semua');

        $pelanggans = Pelanggan::withCount('transaksis')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pelanggan', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%");
                });
            })
            ->when($statusFilter === 'aktif', fn($q) => $q->has('transaksis'))
            ->when($statusFilter === 'baru', fn($q) => $q->doesntHave('transaksis'))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $totalPelangganAll = Pelanggan::count();
        $pelangganAktifCount = Pelanggan::has('transaksis')->count();
        $pelangganBaruBulanIni = Pelanggan::where('created_at', '>=', now()->subDays(30))->count();
        $pelangganBelumTrxCount = Pelanggan::doesntHave('transaksis')->count();

        return view('pelanggan.index', compact(
            'pelanggans', 'search', 'statusFilter',
            'totalPelangganAll', 'pelangganAktifCount',
            'pelangganBaruBulanIni', 'pelangganBelumTrxCount'
        ));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:150',
            'email'          => 'required|email|unique:pelanggans,email',
            'no_telepon'     => 'required|string|max:20',
            'alamat'         => 'required|string',
        ]);

        Pelanggan::create($validated);
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:150',
            'email'          => 'required|email|unique:pelanggans,email,' . $pelanggan->id,
            'no_telepon'     => 'required|string|max:20',
            'alamat'         => 'required|string',
        ]);

        $pelanggan->update($validated);
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggans.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}