<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $fillable = [
        'produk_id',
        'nama_produk',
        'jumlah',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}