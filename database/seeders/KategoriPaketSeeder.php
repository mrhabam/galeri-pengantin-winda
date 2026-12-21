<?php

namespace Database\Seeders;

use App\Models\KategoriPaket;
use Illuminate\Database\Seeder;

class KategoriPaketSeeder extends Seeder
{
    public function run(): void
    {
        KategoriPaket::create([
            'nama_kategori' => 'Paket Prewedding',
            'deskripsi' => 'Sesi foto pra-pernikahan dengan konsep modern dan natural',
        ]);

        KategoriPaket::create([
            'nama_kategori' => 'Paket Pernikahan Standar',
            'deskripsi' => 'Dokumentasi lengkap acara pernikahan dari pagi hingga malam',
        ]);

        KategoriPaket::create([
            'nama_kategori' => 'Paket Pernikahan Premium',
            'deskripsi' => 'Paket lengkap dengan drone, album, dan cinematic video',
        ]);

        KategoriPaket::create([
            'nama_kategori' => 'Paket Lamaran',
            'deskripsi' => 'Dokumentasi acara lamaran dengan styling profesional',
        ]);

        KategoriPaket::create([
            'nama_kategori' => 'Paket Couple Session',
            'deskripsi' => 'Sesi foto pasangan dengan berbagai lokasi pilihan',
        ]);
    }
}
