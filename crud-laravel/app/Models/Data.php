<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    use HasFactory;

    // Nama tabel (opsional, default sudah otomatis "data")
    protected $table = 'data';

    // Kolom yang boleh diisi lewat mass assignment
    protected $fillable = [
        'nik',
        'nama',
        'telepon',
        'alamat',
    ];
}