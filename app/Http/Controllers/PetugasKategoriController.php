<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetugasKategoriController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $query = Kategori::withCount('produks')
            ->withSum('produks', 'stok');

        if ($request->filled('search')) {
            $query->where(
                'nama_kategori',
                'like',
                '%' . $request->search . '%'
            );
        }

        $kategoris = $query
            ->orderBy('nama_kategori')
            ->get();

        return view('petugas.kategori.index', compact('kategoris'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('petugas.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Kategori tersebut sudah tersedia.',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()
            ->route('petugas.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Menampilkan detail kategori beserta produknya
    public function show(Kategori $kategori)
    {
        $produks = $kategori->produks()
            ->latest()
            ->get();

        return view('petugas.kategori.detail', compact(
            'kategori',
            'produks'
        ));
    }

    // Menampilkan form edit kategori
    public function edit(Kategori $kategori)
    {
        return view('petugas.kategori.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategoris', 'nama_kategori')
                    ->ignore($kategori->id),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()
            ->route('petugas.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy(Kategori $kategori)
    {
        if ($kategori->produks()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh produk!'
            );
        }

        $kategori->delete();

        return redirect()
            ->route('petugas.kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
