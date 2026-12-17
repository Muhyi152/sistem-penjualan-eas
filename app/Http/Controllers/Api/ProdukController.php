<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $produks = Produk::with('kategori')
            ->when($search, fn($q) => $q->where('nama_produk', 'like', "%{$search}%"))
            ->latest()
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Daftar produk berhasil diambil',
            'data'    => $produks
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_produk' => 'required|string|max:20|unique:produks,kode_produk',
            'nama_produk' => 'required|string|max:150',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk = Produk::create($data);
        return response()->json([
            'status'  => true,
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $produk->load('kategori')
        ], 201);
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->find($id);
        if (!$produk) {
            return response()->json(['status' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $produk], 200);
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json(['status' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_produk' => 'required|string|max:20|unique:produks,kode_produk,' . $id,
            'nama_produk' => 'required|string|max:150',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);
        return response()->json([
            'status'  => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => $produk->load('kategori')
        ], 200);
    }

    public function destroy($id)
    {
        $produk = Produk::find($id);
        if (!$produk) {
            return response()->json(['status' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}