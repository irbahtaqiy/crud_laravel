<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // Mengambil semua data barang
    public function index()
    {
        return response()->json(Barang::all(), 200);
    }

    // Menyimpan data barang baru
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $payload = [
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ];

        if ($request->hasFile('gambar')) {
            $payload['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang = Barang::create($payload);

        return response()->json($barang, 201);
    }

    // Menghapus data barang
    public function destroy($id)
    {
        $barang = Barang::find($id);
        if ($barang) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }

            $barang->delete();
            return response()->json(['message' => 'Barang berhasil dihapus'], 200);
        }
        return response()->json(['message' => 'Barang tidak ditemukan'], 404);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barangs,kode_barang,' . $id,
            'nama_barang' => 'required|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($validated);

        return response()->json($barang);
    }
}
