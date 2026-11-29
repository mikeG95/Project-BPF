<?php

namespace App\Http\Controllers;

use App\Models\StokMasuk;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuks = StokMasuk::latest()->get();

        return view('owner.stok-masuk.index', compact('stokMasuks'));
    }
}