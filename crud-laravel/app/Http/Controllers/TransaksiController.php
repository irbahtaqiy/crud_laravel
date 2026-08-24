<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'bayar' => 'required|numeric',
            'items' => 'required|array',
            'diskon' => 'nullable|numeric|min:0',
            'kode_voucher' => 'nullable|string',
            'metode_pembayaran' => 'nullable|string'
        ]);

        return DB::transaction(function () use ($request) {
            $totalHarga = 0;

            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['id']);
                if ($barang->stok < $item['qty']) {
                    return response()->json(['message' => "Stok {$barang->nama_barang} tidak mencukupi!"], 400);
                }
                $totalHarga += $barang->harga * $item['qty'];
                $barang->decrement('stok', $item['qty']);
            }

            $diskon = max(0, min((int) $request->input('diskon', 0), $totalHarga));
            $totalBayar = $totalHarga - $diskon;
            $metode = $request->metode_pembayaran ?? 'tunai';

            if ($request->bayar < $totalBayar) {
                return response()->json(['message' => 'Uang pembayaran kurang!'], 400);
            }

            $transaksi = Transaksi::create([
                'no_nota' => 'TRX-' . time(),
                'metode_pembayaran' => $metode,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'kode_voucher' => $request->kode_voucher,
                'bayar' => $request->bayar,
                'kembali' => $request->bayar - $totalBayar,
            ]);

            return response()->json(['message' => 'Transaksi Berhasil', 'data' => $transaksi], 201);
        });
    }

    public function index()
    {
        return Transaksi::orderBy('created_at', 'desc')->get();
    }
}
