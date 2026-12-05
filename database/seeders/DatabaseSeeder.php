<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun dummy
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password123'),
            ]
        );

        // 30 DATA DUMMY PRODUK
        $produks = [

            // ================= SEMEN =================
            [
                'nama_produk' => 'Semen Tiga Roda 50kg',
                'kategori' => 'Semen',
                'harga' => 75000,
                'stok' => 100,
                'deskripsi' => 'Semen berkualitas untuk konstruksi bangunan.'
            ],
            [
                'nama_produk' => 'Semen Padang 50kg',
                'kategori' => 'Semen',
                'harga' => 72000,
                'stok' => 80,
                'deskripsi' => 'Semen untuk pembangunan rumah dan gedung.'
            ],
            [
                'nama_produk' => 'Semen Portland 40kg',
                'kategori' => 'Semen',
                'harga' => 65000,
                'stok' => 60,
                'deskripsi' => 'Semen Portland untuk berbagai kebutuhan konstruksi.'
            ],
            [
                'nama_produk' => 'Semen Mortar 40kg',
                'kategori' => 'Semen',
                'harga' => 85000,
                'stok' => 45,
                'deskripsi' => 'Mortar instan untuk pekerjaan pemasangan.'
            ],
            [
                'nama_produk' => 'Semen Putih 40kg',
                'kategori' => 'Semen',
                'harga' => 110000,
                'stok' => 35,
                'deskripsi' => 'Semen putih untuk pekerjaan finishing.'
            ],
            [
                'nama_produk' => 'Semen Instan Perekat Bata',
                'kategori' => 'Semen',
                'harga' => 95000,
                'stok' => 40,
                'deskripsi' => 'Perekat instan untuk pemasangan bata ringan.'
            ],

            // ================= CAT =================
            [
                'nama_produk' => 'Cat Tembok Putih 5kg',
                'kategori' => 'Cat',
                'harga' => 135000,
                'stok' => 50,
                'deskripsi' => 'Cat tembok interior warna putih.'
            ],
            [
                'nama_produk' => 'Cat Tembok Eksterior 25kg',
                'kategori' => 'Cat',
                'harga' => 550000,
                'stok' => 30,
                'deskripsi' => 'Cat untuk dinding luar yang tahan terhadap cuaca.'
            ],
            [
                'nama_produk' => 'Cat Kayu dan Besi 1kg',
                'kategori' => 'Cat',
                'harga' => 65000,
                'stok' => 45,
                'deskripsi' => 'Cat pelapis untuk permukaan kayu dan besi.'
            ],
            [
                'nama_produk' => 'Cat Dasar Tembok 5kg',
                'kategori' => 'Cat',
                'harga' => 120000,
                'stok' => 40,
                'deskripsi' => 'Cat dasar untuk persiapan pengecatan dinding.'
            ],
            [
                'nama_produk' => 'Cat Genteng 5kg',
                'kategori' => 'Cat',
                'harga' => 175000,
                'stok' => 25,
                'deskripsi' => 'Cat pelapis untuk permukaan genteng.'
            ],
            [
                'nama_produk' => 'Cat Besi Anti Karat 1kg',
                'kategori' => 'Cat',
                'harga' => 85000,
                'stok' => 35,
                'deskripsi' => 'Cat pelindung permukaan besi.'
            ],

            // ================= BESI =================
            [
                'nama_produk' => 'Besi Beton 8mm',
                'kategori' => 'Besi',
                'harga' => 45000,
                'stok' => 150,
                'deskripsi' => 'Besi beton untuk kebutuhan konstruksi.'
            ],
            [
                'nama_produk' => 'Besi Beton 10mm',
                'kategori' => 'Besi',
                'harga' => 65000,
                'stok' => 120,
                'deskripsi' => 'Besi beton untuk struktur bangunan.'
            ],
            [
                'nama_produk' => 'Besi Hollow 4x4',
                'kategori' => 'Besi',
                'harga' => 95000,
                'stok' => 70,
                'deskripsi' => 'Besi hollow untuk rangka dan konstruksi.'
            ],
            [
                'nama_produk' => 'Besi Beton 12mm',
                'kategori' => 'Besi',
                'harga' => 85000,
                'stok' => 90,
                'deskripsi' => 'Besi beton untuk konstruksi bangunan.'
            ],
            [
                'nama_produk' => 'Besi Siku 4x4',
                'kategori' => 'Besi',
                'harga' => 75000,
                'stok' => 65,
                'deskripsi' => 'Besi siku untuk rangka dan penyangga.'
            ],
            [
                'nama_produk' => 'Besi Hollow 2x4',
                'kategori' => 'Besi',
                'harga' => 80000,
                'stok' => 55,
                'deskripsi' => 'Besi hollow untuk rangka ringan.'
            ],

            // ================= KAYU =================
            [
                'nama_produk' => 'Kayu Balok 4x6',
                'kategori' => 'Kayu',
                'harga' => 85000,
                'stok' => 60,
                'deskripsi' => 'Kayu balok untuk kebutuhan konstruksi.'
            ],
            [
                'nama_produk' => 'Papan Kayu 2 Meter',
                'kategori' => 'Kayu',
                'harga' => 55000,
                'stok' => 90,
                'deskripsi' => 'Papan kayu untuk kebutuhan bangunan.'
            ],
            [
                'nama_produk' => 'Kayu Reng 2 Meter',
                'kategori' => 'Kayu',
                'harga' => 25000,
                'stok' => 100,
                'deskripsi' => 'Kayu reng untuk rangka atap.'
            ],
            [
                'nama_produk' => 'Kayu Usuk 3 Meter',
                'kategori' => 'Kayu',
                'harga' => 65000,
                'stok' => 50,
                'deskripsi' => 'Kayu usuk untuk konstruksi atap.'
            ],
            [
                'nama_produk' => 'Triplek 3mm',
                'kategori' => 'Kayu',
                'harga' => 55000,
                'stok' => 75,
                'deskripsi' => 'Lembaran triplek untuk kebutuhan bangunan.'
            ],
            [
                'nama_produk' => 'Triplek 9mm',
                'kategori' => 'Kayu',
                'harga' => 110000,
                'stok' => 45,
                'deskripsi' => 'Triplek dengan ketebalan 9mm.'
            ],

            // ================= PERALATAN =================
            [
                'nama_produk' => 'Paku 5cm 1kg',
                'kategori' => 'Peralatan',
                'harga' => 22000,
                'stok' => 100,
                'deskripsi' => 'Paku untuk kebutuhan pertukangan.'
            ],
            [
                'nama_produk' => 'Palu Besi',
                'kategori' => 'Peralatan',
                'harga' => 45000,
                'stok' => 35,
                'deskripsi' => 'Palu besi untuk pekerjaan konstruksi.'
            ],
            [
                'nama_produk' => 'Gergaji Kayu',
                'kategori' => 'Peralatan',
                'harga' => 60000,
                'stok' => 25,
                'deskripsi' => 'Gergaji manual untuk memotong kayu.'
            ],
            [
                'nama_produk' => 'Meteran 5 Meter',
                'kategori' => 'Peralatan',
                'harga' => 30000,
                'stok' => 40,
                'deskripsi' => 'Alat ukur untuk pekerjaan bangunan.'
            ],
            [
                'nama_produk' => 'Sekop Pasir',
                'kategori' => 'Peralatan',
                'harga' => 55000,
                'stok' => 30,
                'deskripsi' => 'Sekop untuk memindahkan pasir dan material.'
            ],
            [
                'nama_produk' => 'Tang Potong',
                'kategori' => 'Peralatan',
                'harga' => 40000,
                'stok' => 28,
                'deskripsi' => 'Tang untuk pekerjaan pemotongan kabel.'
            ],
        ];

        // Memasukkan produk tanpa menggandakan nama
        foreach ($produks as $produk) {
            Produk::firstOrCreate(
                ['nama_produk' => $produk['nama_produk']],
                $produk
            );
        }
    }
}
