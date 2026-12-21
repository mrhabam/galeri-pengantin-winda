<?php

namespace Database\Seeders;

use App\Models\PaketFoto;
use Illuminate\Database\Seeder;

class PaketFotoSeeder extends Seeder
{
    public function run(): void
    {
        PaketFoto::create([
            'id_kategori' => 1,
            'nama_paket' => 'Prewedding Sunset Beach',
            'harga' => 2500000,
            'deskripsi' => '2 Fotografer, 1 Album Eksklusif, Edit 25 Foto',
            'durasi_jam' => 4,
        ]);

        PaketFoto::create([
            'id_kategori' => 1,
            'nama_paket' => 'Prewedding Garden Theme',
            'harga' => 2200000,
            'deskripsi' => '1 Fotografer, 1 Make-up Artist, Edit 20 Foto',
            'durasi_jam' => 3,
        ]);

        PaketFoto::create([
            'id_kategori' => 2,
            'nama_paket' => 'Pernikahan Standar A',
            'harga' => 4500000,
            'deskripsi' => 'Dokumentasi akad dan resepsi 1 hari penuh',
            'durasi_jam' => 8,
        ]);

        PaketFoto::create([
            'id_kategori' => 3,
            'nama_paket' => 'Pernikahan Premium Gold',
            'harga' => 7500000,
            'deskripsi' => 'Drone, 2 Videografer, 2 Fotografer, Cetak Foto Besar',
            'durasi_jam' => 10,
        ]);

        PaketFoto::create([
            'id_kategori' => 4,
            'nama_paket' => 'Lamaran Romantis',
            'harga' => 1500000,
            'deskripsi' => 'Dokumentasi acara tunangan dan keluarga',
            'durasi_jam' => 3,
        ]);

        PaketFoto::create([
            'id_kategori' => 5,
            'nama_paket' => 'Couple Session Casual',
            'harga' => 1000000,
            'deskripsi' => 'Sesi santai 2 jam dengan 10 foto edit',
            'durasi_jam' => 2,
        ]);

        PaketFoto::create([
            'id_kategori' => 1,
            'nama_paket' => 'Prewedding Royal Tradition',
            'harga' => 3500000,
            'deskripsi' => 'Busana adat daerah dengan aksesoris lengkap',
            'durasi_jam' => 5,
        ]);
    }
}
