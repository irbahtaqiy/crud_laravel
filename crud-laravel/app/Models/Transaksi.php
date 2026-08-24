<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
  protected $fillable = ['no_nota', 'total_harga', 'diskon', 'kode_voucher', 'bayar', 'kembali', 'metode_pembayaran'];
}
