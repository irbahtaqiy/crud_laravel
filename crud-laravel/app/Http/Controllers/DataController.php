<?php

namespace App\Http\Controllers;

use App\Models\Data;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DataController extends Controller
{
    /**
     * GET /api/data
     * Menampilkan semua data
     */
    public function index()
    {
        $data = Data::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diambil',
            'data'    => $data,
        ], 200);
    }

    /**
     * POST /api/data
     * Menyimpan data baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik'     => 'required|string|max:20',
            'nama'    => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat'  => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = Data::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data'    => $data,
        ], 201);
    }

    /**
     * GET /api/data/{id}
     * Menampilkan satu data berdasarkan ID
     */
    public function show(string $id)
    {
        $data = Data::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data berhasil diambil',
            'data'    => $data,
        ], 200);
    }

    /**
     * PUT/PATCH /api/data/{id}
     * Mengupdate data berdasarkan ID
     */
    public function update(Request $request, string $id)
    {
        $data = Data::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nik'     => 'sometimes|required|string|max:20',
            'nama'    => 'sometimes|required|string|max:255',
            'telepon' => 'sometimes|required|string|max:20',
            'alamat'  => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
            'data'    => $data,
        ], 200);
    }

    /**
     * DELETE /api/data/{id}
     * Menghapus data berdasarkan ID
     */
    public function destroy(string $id)
    {
        $data = Data::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}
