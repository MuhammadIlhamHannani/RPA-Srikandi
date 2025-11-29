<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanAyam extends Model
{
    protected $table = 'penjualan_ayam';
    protected $fillable = [
        'user_id',
        'tanggal',
        'pembeli',
        'jenis',
        'bagian',
        'jumlah_kg',
        'harga_per_kg',
        'total_penjualan',
        'keterangan',
    ];
}
