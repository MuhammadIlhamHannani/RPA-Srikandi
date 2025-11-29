<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianAyam extends Model
{
    protected $table = 'pembelian_ayam';
    protected $fillable = [
        'user_id',
        'tanggal',
        'asal_ayam',
        'jenis_ayam',
        'jumlah_kg',
        'harga_per_kg',
        'total_pembelian',
        'keterangan', // kita tambahkan nanti
    ];
}
