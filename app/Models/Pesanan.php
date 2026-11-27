<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'nama_pembeli',
        'no_hp',
        'alamat',
        'total_harga',
        'status',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}

