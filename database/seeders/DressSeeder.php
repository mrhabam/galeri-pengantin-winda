<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DressSeeder extends Seeder
{
    public function run(): void
    {
        $categoryName = 'Gaun Pengantin';
        $existingCategory = DB::table('kategori_produks')
            ->where('nama_kategori', $categoryName)
            ->first();

        if ($existingCategory) {
            $kategoriId = $existingCategory->kategori_id;
        } else {
            $kategoriId = DB::table('kategori_produks')->insertGetId([
                'nama_kategori' => $categoryName,
                'deskripsi' => 'Koleksi gaun pengantin dan gaun pesta Galeri Pengantin Winda.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $dresses = [
            [
                'nama_produk' => 'Gaun Pengantin 1 - Navy Gelap',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin elegan warna navy gelap dengan detail payet mewah.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/1.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 2 - Abu-abu Payet',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin nuansa abu-abu dengan taburan payet berkilau.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/2.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 3 - Burgundy Payet Ekor Panjang',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin warna burgundy dengan detail payet dan ekor tulle panjang.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/3.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 4 - Coklat Gelap',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin warna gelap dengan bordir klasik dan ekor panjang.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/4.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 5 - Putih / Ivory',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin putih gading dengan detail brokat dan payet halus.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/5.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 6 - Biru Royal Ballgown',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin ballgown biru royal dengan aksen berkilau di bagian dada.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/6.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 7 - Rose Gold Ballgown Lengan Balon',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin ballgown rose gold dengan lengan tulle balon dan bordir penuh.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/7.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 8 - Putih / Silver Payet',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin putih bernuansa silver dengan veil panjang dan payet elegan.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/8.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 9 - Champagne Gold',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin warna champagne gold dengan bordir mewah dan cape tulle.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/9.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 10 - Dusty Pink / Mauve',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin warna dusty pink/mauve dengan potongan mermaid dan ekor lebar.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/10.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 11 - Kuning Emas Bordir',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin kuning keemasan dengan bordir sulur penuh dan veil panjang.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/11.png',
                'status_produk' => 'tersedia',
            ],
            [
                'nama_produk' => 'Gaun Pengantin 12 - Biru Muda / Ice Blue',
                'kategori_id' => $kategoriId,
                'deskripsi' => 'Gaun pengantin warna biru muda lembut dengan detail payet dan hijab/veil serasi.',
                'harga_sewa' => 250,
                'stok' => 1,
                'foto' => 'images/12.png',
                'status_produk' => 'tersedia',
            ],
        ];

        foreach ($dresses as $dress) {
            DB::table('produks')->updateOrInsert(
                ['nama_produk' => $dress['nama_produk']],
                array_merge($dress, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}