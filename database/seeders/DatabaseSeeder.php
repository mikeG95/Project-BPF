<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $now = Carbon::now();

        /* ==========================================
           1. SEED KATEGORI (kalau tabelnya ada)
        ========================================== */
        $kategoris = [
            ['nama_kategori' => 'Semen',     'deskripsi' => 'Semen portland, mortar, dan bahan perekat untuk konstruksi.'],
            ['nama_kategori' => 'Cat',       'deskripsi' => 'Cat tembok, cat kayu, cat besi, dan pelapis finishing.'],
            ['nama_kategori' => 'Besi',      'deskripsi' => 'Besi beton, hollow, siku, dan material logam lainnya.'],
            ['nama_kategori' => 'Kayu',      'deskripsi' => 'Kayu balok, reng, usuk, triplek, dan papan olahan.'],
            ['nama_kategori' => 'Peralatan', 'deskripsi' => 'Paku, palu, gergaji, meteran, dan alat kerja bangunan.'],
        ];

        $hasKategoriTable = Schema::hasTable('kategoris');

        if ($hasKategoriTable) {
            $hasDeskripsiKategori = Schema::hasColumn('kategoris', 'deskripsi');

            foreach ($kategoris as $k) {
                $payload = [
                    'nama_kategori' => $k['nama_kategori'],
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];

                if ($hasDeskripsiKategori) {
                    $payload['deskripsi'] = $k['deskripsi'];
                }

                DB::table('kategoris')->updateOrInsert(
                    ['nama_kategori' => $k['nama_kategori']],
                    $payload
                );
            }
        }

        // Map nama_kategori => id (kalau tabelnya ada)
        $kategoriMap = $hasKategoriTable
            ? DB::table('kategoris')->pluck('id', 'nama_kategori')->toArray()
            : [];

        /* ==========================================
           2. AKUN DUMMY
        ========================================== */
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name'     => 'Test User',
                'password' => bcrypt('password123'),
            ]
        );

        /* ==========================================
           3. DATA DUMMY PRODUK
        ========================================== */
        $produks = [

            // ============ SEMEN ============
            ['nama_produk' => 'Semen Tiga Roda 50kg',      'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 75000,  'stok' => 100, 'deskripsi' => 'Semen berkualitas untuk konstruksi bangunan.'],
            ['nama_produk' => 'Semen Padang 50kg',         'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 72000,  'stok' => 80,  'deskripsi' => 'Semen untuk pembangunan rumah dan gedung.'],
            ['nama_produk' => 'Semen Portland 40kg',       'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 65000,  'stok' => 60,  'deskripsi' => 'Semen Portland untuk berbagai kebutuhan konstruksi.'],
            ['nama_produk' => 'Semen Mortar 40kg',         'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 85000,  'stok' => 45,  'deskripsi' => 'Mortar instan untuk pekerjaan pemasangan.'],
            ['nama_produk' => 'Semen Putih 40kg',          'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 110000, 'stok' => 35,  'deskripsi' => 'Semen putih untuk pekerjaan finishing.'],
            ['nama_produk' => 'Semen Instan Perekat Bata', 'kategori' => 'Semen', 'satuan' => 'Sak',    'harga' => 95000,  'stok' => 40,  'deskripsi' => 'Perekat instan untuk pemasangan bata ringan.'],

            // ============ CAT ============
            ['nama_produk' => 'Cat Tembok Putih 5kg',      'kategori' => 'Cat', 'satuan' => 'Kaleng', 'harga' => 135000, 'stok' => 50, 'deskripsi' => 'Cat tembok interior warna putih.'],
            ['nama_produk' => 'Cat Tembok Eksterior 25kg', 'kategori' => 'Cat', 'satuan' => 'Pail',   'harga' => 550000, 'stok' => 30, 'deskripsi' => 'Cat untuk dinding luar yang tahan terhadap cuaca.'],
            ['nama_produk' => 'Cat Kayu dan Besi 1kg',     'kategori' => 'Cat', 'satuan' => 'Kaleng', 'harga' => 65000,  'stok' => 45, 'deskripsi' => 'Cat pelapis untuk permukaan kayu dan besi.'],
            ['nama_produk' => 'Cat Dasar Tembok 5kg',      'kategori' => 'Cat', 'satuan' => 'Kaleng', 'harga' => 120000, 'stok' => 40, 'deskripsi' => 'Cat dasar untuk persiapan pengecatan dinding.'],
            ['nama_produk' => 'Cat Genteng 5kg',           'kategori' => 'Cat', 'satuan' => 'Kaleng', 'harga' => 175000, 'stok' => 25, 'deskripsi' => 'Cat pelapis untuk permukaan genteng.'],
            ['nama_produk' => 'Cat Besi Anti Karat 1kg',   'kategori' => 'Cat', 'satuan' => 'Kaleng', 'harga' => 85000,  'stok' => 35, 'deskripsi' => 'Cat pelindung permukaan besi.'],

            // ============ BESI ============
            ['nama_produk' => 'Besi Beton 8mm',  'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 45000, 'stok' => 150, 'deskripsi' => 'Besi beton untuk kebutuhan konstruksi.'],
            ['nama_produk' => 'Besi Beton 10mm', 'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 65000, 'stok' => 120, 'deskripsi' => 'Besi beton untuk struktur bangunan.'],
            ['nama_produk' => 'Besi Hollow 4x4', 'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 95000, 'stok' => 70,  'deskripsi' => 'Besi hollow untuk rangka dan konstruksi.'],
            ['nama_produk' => 'Besi Beton 12mm', 'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 85000, 'stok' => 90,  'deskripsi' => 'Besi beton untuk konstruksi bangunan.'],
            ['nama_produk' => 'Besi Siku 4x4',   'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 75000, 'stok' => 65,  'deskripsi' => 'Besi siku untuk rangka dan penyangga.'],
            ['nama_produk' => 'Besi Hollow 2x4', 'kategori' => 'Besi', 'satuan' => 'Batang', 'harga' => 80000, 'stok' => 55,  'deskripsi' => 'Besi hollow untuk rangka ringan.'],

            // ============ KAYU ============
            ['nama_produk' => 'Kayu Balok 4x6',     'kategori' => 'Kayu', 'satuan' => 'Batang', 'harga' => 85000,  'stok' => 60,  'deskripsi' => 'Kayu balok untuk kebutuhan konstruksi.'],
            ['nama_produk' => 'Papan Kayu 2 Meter', 'kategori' => 'Kayu', 'satuan' => 'Lembar', 'harga' => 55000,  'stok' => 90,  'deskripsi' => 'Papan kayu untuk kebutuhan bangunan.'],
            ['nama_produk' => 'Kayu Reng 2 Meter',  'kategori' => 'Kayu', 'satuan' => 'Batang', 'harga' => 25000,  'stok' => 100, 'deskripsi' => 'Kayu reng untuk rangka atap.'],
            ['nama_produk' => 'Kayu Usuk 3 Meter',  'kategori' => 'Kayu', 'satuan' => 'Batang', 'harga' => 65000,  'stok' => 50,  'deskripsi' => 'Kayu usuk untuk konstruksi atap.'],
            ['nama_produk' => 'Triplek 3mm',        'kategori' => 'Kayu', 'satuan' => 'Lembar', 'harga' => 55000,  'stok' => 75,  'deskripsi' => 'Lembaran triplek untuk kebutuhan bangunan.'],
            ['nama_produk' => 'Triplek 9mm',        'kategori' => 'Kayu', 'satuan' => 'Lembar', 'harga' => 110000, 'stok' => 45,  'deskripsi' => 'Triplek dengan ketebalan 9mm.'],

            // ============ PERALATAN ============
            ['nama_produk' => 'Paku 5cm 1kg',    'kategori' => 'Peralatan', 'satuan' => 'Pack', 'harga' => 22000, 'stok' => 100, 'deskripsi' => 'Paku untuk kebutuhan pertukangan.'],
            ['nama_produk' => 'Palu Besi',       'kategori' => 'Peralatan', 'satuan' => 'Pcs',  'harga' => 45000, 'stok' => 35,  'deskripsi' => 'Palu besi untuk pekerjaan konstruksi.'],
            ['nama_produk' => 'Gergaji Kayu',    'kategori' => 'Peralatan', 'satuan' => 'Pcs',  'harga' => 60000, 'stok' => 25,  'deskripsi' => 'Gergaji manual untuk memotong kayu.'],
            ['nama_produk' => 'Meteran 5 Meter', 'kategori' => 'Peralatan', 'satuan' => 'Pcs',  'harga' => 30000, 'stok' => 40,  'deskripsi' => 'Alat ukur untuk pekerjaan bangunan.'],
            ['nama_produk' => 'Sekop Pasir',     'kategori' => 'Peralatan', 'satuan' => 'Pcs',  'harga' => 55000, 'stok' => 30,  'deskripsi' => 'Sekop untuk memindahkan pasir dan material.'],
            ['nama_produk' => 'Tang Potong',     'kategori' => 'Peralatan', 'satuan' => 'Pcs',  'harga' => 40000, 'stok' => 28,  'deskripsi' => 'Tang untuk pekerjaan pemotongan kabel.'],
        ];

        /* ==========================================
           4. DETEKSI STRUKTUR TABEL PRODUKS
        ========================================== */
        $hasKategoriId      = Schema::hasColumn('produks', 'kategori_id');
        $hasKategoriString  = Schema::hasColumn('produks', 'kategori');
        $hasSatuan          = Schema::hasColumn('produks', 'satuan');
        $hasFoto            = Schema::hasColumn('produks', 'foto_produk');

        /* ==========================================
           5. INSERT PRODUK
        ========================================== */
        foreach ($produks as $p) {
            $namaKategori = $p['kategori'];
            unset($p['kategori']);

            $payload = [
                'nama_produk' => $p['nama_produk'],
                'harga'       => $p['harga'],
                'stok'        => $p['stok'],
                'deskripsi'   => $p['deskripsi'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ];

            if ($hasKategoriId) {
                $payload['kategori_id'] = $kategoriMap[$namaKategori] ?? null;
            }

            if ($hasKategoriString) {
                $payload['kategori'] = $namaKategori;
            }

            if ($hasSatuan && isset($p['satuan'])) {
                $payload['satuan'] = $p['satuan'];
            }

            if ($hasFoto) {
                $payload['foto_produk'] = null;
            }

            DB::table('produks')->updateOrInsert(
                ['nama_produk' => $p['nama_produk']],
                $payload
            );
        }

        /* ==========================================
           6. LOG OUTPUT
        ========================================== */
        $this->command->info('=================================');
        $this->command->info('✅ SEEDER SELESAI');
        $this->command->info('=================================');

        if ($hasKategoriTable) {
            $this->command->info('📁 Kategori    : ' . count($kategoris) . ' baris');
        } else {
            $this->command->warn('⚠️  Tabel "kategoris" tidak ditemukan — kategori tidak di-seed.');
        }

        $this->command->info('📦 Produk      : ' . count($produks) . ' baris');
        $this->command->info('👤 User dummy  : 1 akun (test@example.com)');
        $this->command->info('=================================');

        if ($hasKategoriId) {
            $this->command->info('🔗 Produk ter-link ke kategori via "kategori_id".');
        } elseif ($hasKategoriString) {
            $this->command->info('🔗 Produk pakai kolom string "kategori".');
        } else {
            $this->command->warn('⚠️  Kolom kategori_id / kategori tidak ditemukan di produks.');
        }
    }
}
