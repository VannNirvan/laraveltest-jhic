<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama_produk',
        'rating',
        'deskripsi',
        'harga',
        'jumlah_yang_terjual',
        'sisa_stok',
    ];
}
