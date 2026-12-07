
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom kategori_id
        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('kategori')
                ->constrained('kategoris')
                ->nullOnDelete();
        });

        // Ambil kategori lama dari tabel produks
        $kategoriLama = DB::table('produks')
            ->whereNotNull('kategori')
            ->distinct()
            ->pluck('kategori');

        // Pindahkan kategori lama ke tabel kategoris
        foreach ($kategoriLama as $namaKategori) {

            $idKategori = DB::table('kategoris')
                ->where('nama_kategori', $namaKategori)
                ->value('id');

            if (!$idKategori) {
                $idKategori = DB::table('kategoris')->insertGetId([
                    'nama_kategori' => $namaKategori,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Hubungkan produk dengan kategori
            DB::table('produks')
                ->where('kategori', $namaKategori)
                ->update([
                    'kategori_id' => $idKategori
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });
    }
};
