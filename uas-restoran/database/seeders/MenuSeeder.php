<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'id_menu' => 'MN001',
                'nama_menu' => 'Nasi Goreng Spesial',
                'kategori' => 'Makanan Utama',
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng dengan telur mata sapi, ayam suwir, dan kerupuk',
                'gambar' => 'nasi-goreng.jpg',
            ],
            [
                'id_menu' => 'MN002',
                'nama_menu' => 'Mie Ayam Bakso',
                'kategori' => 'Makanan Utama',
                'harga' => 20000,
                'deskripsi' => 'Mie ayam dengan bakso dan pangsit goreng',
                'gambar' => 'mie-ayam.jpg',
            ],
            [
                'id_menu' => 'MN003',
                'nama_menu' => 'Ayam Bakar Madu',
                'kategori' => 'Makanan Utama',
                'harga' => 30000,
                'deskripsi' => 'Ayam bakar dengan saus madu pedas manis',
                'gambar' => 'ayam-bakar.jpg',
            ],
            [
                'id_menu' => 'MN004',
                'nama_menu' => 'Soto Ayam',
                'kategori' => 'Makanan Utama',
                'harga' => 18000,
                'deskripsi' => 'Soto ayam kuah bening dengan nasi dan kerupuk',
                'gambar' => 'soto-ayam.jpg',
            ],
            [
                'id_menu' => 'MN005',
                'nama_menu' => 'Rendang Daging',
                'kategori' => 'Makanan Utama',
                'harga' => 35000,
                'deskripsi' => 'Rendang daging sapi empuk dengan bumbu rempah',
                'gambar' => 'rendang.jpg',
            ],
            [
                'id_menu' => 'MN006',
                'nama_menu' => 'Gado-Gado',
                'kategori' => 'Makanan Ringan',
                'harga' => 15000,
                'deskripsi' => 'Sayuran segar dengan saus kacang dan lontong',
                'gambar' => 'gado-gado.jpg',
            ],
            [
                'id_menu' => 'MN007',
                'nama_menu' => 'Sate Ayam',
                'kategori' => 'Makanan Ringan',
                'harga' => 22000,
                'deskripsi' => '10 tusuk sate ayam dengan saus kacang dan lontong',
                'gambar' => 'sate-ayam.jpg',
            ],
            [
                'id_menu' => 'MN008',
                'nama_menu' => 'Bakso Jumbo',
                'kategori' => 'Makanan Utama',
                'harga' => 23000,
                'deskripsi' => 'Bakso ukuran jumbo dengan mie dan pangsit',
                'gambar' => 'bakso.jpg',
            ],
            [
                'id_menu' => 'MN009',
                'nama_menu' => 'Nasi Uduk',
                'kategori' => 'Makanan Utama',
                'harga' => 17000,
                'deskripsi' => 'Nasi uduk dengan ayam goreng dan sambal',
                'gambar' => 'nasi-uduk.jpg',
            ],
            [
                'id_menu' => 'MN010',
                'nama_menu' => 'Ayam Geprek',
                'kategori' => 'Makanan Utama',
                'harga' => 20000,
                'deskripsi' => 'Ayam goreng crispy dengan sambal geprek pedas',
                'gambar' => 'ayam-geprek.jpg',
            ],
            [
                'id_menu' => 'MN011',
                'nama_menu' => 'Es Teh Manis',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'deskripsi' => 'Es teh manis segar',
                'gambar' => 'es-teh.jpg',
            ],
            [
                'id_menu' => 'MN012',
                'nama_menu' => 'Jus Alpukat',
                'kategori' => 'Minuman',
                'harga' => 12000,
                'deskripsi' => 'Jus alpukat segar dengan cokelat',
                'gambar' => 'jusalpukat.jpg',
            ],
            [
                'id_menu' => 'MN013',
                'nama_menu' => 'Kopi Susu',
                'kategori' => 'Minuman',
                'harga' => 10000,
                'deskripsi' => 'Kopi susu hangat atau dingin',
                'gambar' => 'kopi-susu.jpg',
            ],
            [
                'id_menu' => 'MN014',
                'nama_menu' => 'Jus Jeruk',
                'kategori' => 'Minuman',
                'harga' => 10000,
                'deskripsi' => 'Jus jeruk segar tanpa gula tambahan',
                'gambar' => 'jus-jeruk.jpg',
            ],
            [
                'id_menu' => 'MN015',
                'nama_menu' => 'Es Campur',
                'kategori' => 'Dessert',
                'harga' => 15000,
                'deskripsi' => 'Es campur dengan berbagai macam buah dan jelly',
                'gambar' => 'es-campur.jpg',
            ],
        ];

        foreach ($menus as $menu) {
            \App\Models\Menu::create($menu);
        }
    }
}
