<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operasional extends Model
{
    use HasFactory;

    protected $table = 'operasional';

    protected $fillable = [
        'user_id',
        'tanggal',
        'operasional',
        'keterangan',
        'jumlah',
        'harga_per_unit',
        'total_biaya',
    ];
}
