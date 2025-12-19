<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori contoh
        $kategori1 = Kategori::create([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Produk elektronik dan gadget'
        ]);

        $kategori2 = Kategori::create([
            'nama_kategori' => 'Pakaian',
            'deskripsi' => 'Pakaian pria, wanita, dan anak-anak'
        ]);

        $kategori3 = Kategori::create([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Makanan dan minuman'
        ]);

        // Buat produk contoh
        Produk::create([
            'nama_produk' => 'Smartphone XYZ',
            'kategori_id' => $kategori1->id,
            'deskripsi' => 'Smartphone dengan kamera 48MP dan baterai 5000mAh',
            'harga' => 2500000,
            'stok' => 15
        ]);

        Produk::create([
            'nama_produk' => 'Laptop ABC',
            'kategori_id' => $kategori1->id,
            'deskripsi' => 'Laptop dengan processor i5 dan RAM 8GB',
            'harga' => 8000000,
            'stok' => 8
        ]);

        Produk::create([
            'nama_produk' => 'Kaos Polo',
            'kategori_id' => $kategori2->id,
            'deskripsi' => 'Kaos polo katun premium berbagai warna',
            'harga' => 150000,
            'stok' => 50
        ]);

        Produk::create([
            'nama_produk' => 'Snack Keripik',
            'kategori_id' => $kategori3->id,
            'deskripsi' => 'Snack keripik kentang berbagai rasa',
            'harga' => 20000,
            'stok' => 100
        ]);
    }
}
