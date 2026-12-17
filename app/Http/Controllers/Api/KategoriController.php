<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('produks')->get();
        return response()->json([
            'status'  => true,
            'message' => 'Daftar kategori berhasil diambil',
            'data'    => $kategoris
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = Kategori::create($validator->validated());
        return response()->json([
            'status'  => true,
            'message' => 'Kategori berhasil dibuat',
            'data'    => $kategori
        ], 201);
    }

    public function show($id)
    {
        $kategori = Kategori::with('produks')->find($id);
        if (!$kategori) {
            return response()->json(['status' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }

        return response()->json(['status' => true, 'data' => $kategori], 200);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['status' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $id,
            'deskripsi'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori->update($validator->validated());
        return response()->json([
            'status'  => true,
            'message' => 'Kategori berhasil diperbarui',
            'data'    => $kategori
        ], 200);
    }

    public function destroy($id)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return response()->json(['status' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }

        $kategori->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }
}