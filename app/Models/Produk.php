<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
    ];


public function keranjangs()
{
    return $this->hasMany(Keranjang::class);
}

public function detailPesanan()
{
    return $this->hasMany(DetailPesanan::class, 'produk_id');
}
}
