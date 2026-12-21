<?php

namespace Database\Seeders;

use App\Models\GaleriFoto;
use Illuminate\Database\Seeder;

class GaleriFotoSeeder extends Seeder
{
    public function run(): void
    {
        // Prewedding Sunset Beach
        GaleriFoto::create([
            'id_paket' => 1,
            'url_foto' => '/images/prewedding/sunset1.jpg',
            'judul' => 'Couple di Pantai Saat Sunset',
        ]);

        GaleriFoto::create([
            'id_paket' => 1,
            'url_foto' => '/images/prewedding/sunset2.jpg',
            'judul' => 'Moment Romantis dengan Latar Langit Oranye',
        ]);

        GaleriFoto::create([
            'id_paket' => 1,
            'url_foto' => '/images/prewedding/sunset3.jpg',
            'judul' => 'Close-up Couple di Tepi Pantai',
        ]);

        // Prewedding Garden Theme
        GaleriFoto::create([
            'id_paket' => 2,
            'url_foto' => '/images/prewedding/garden1.jpg',
            'judul' => 'Bunga-Bunga di Latar Belakang',
        ]);

        GaleriFoto::create([
            'id_paket' => 2,
            'url_foto' => '/images/prewedding/garden2.jpg',
            'judul' => 'Couple di Taman Bunga',
        ]);

        // Pernikahan Standar
        GaleriFoto::create([
            'id_paket' => 3,
            'url_foto' => '/images/pernikahan/akad1.jpg',
            'judul' => 'Moment Akad Nikah',
        ]);

        GaleriFoto::create([
            'id_paket' => 3,
            'url_foto' => '/images/pernikahan/resepsi1.jpg',
            'judul' => 'Couple Potong Kue',
        ]);

        // Pernikahan Premium
        GaleriFoto::create([
            'id_paket' => 4,
            'url_foto' => '/images/pernikahan/premium1.jpg',
            'judul' => 'Aerial Shot dengan Drone',
        ]);

        GaleriFoto::create([
            'id_paket' => 4,
            'url_foto' => '/images/pernikahan/premium2.jpg',
            'judul' => 'Detail Decoration',
        ]);

        // Lamaran
        GaleriFoto::create([
            'id_paket' => 5,
            'url_foto' => '/images/lamaran/lamaran1.jpg',
            'judul' => 'Moment Melamar',
        ]);

        GaleriFoto::create([
            'id_paket' => 5,
            'url_foto' => '/images/lamaran/lamaran2.jpg',
            'judul' => 'Keluarga Bersama',
        ]);

        // Couple Session
        GaleriFoto::create([
            'id_paket' => 6,
            'url_foto' => '/images/couple/casual1.jpg',
            'judul' => 'Couple Session Casual',
        ]);

        GaleriFoto::create([
            'id_paket' => 6,
            'url_foto' => '/images/couple/casual2.jpg',
            'judul' => 'Moment Santai di Pantai',
        ]);

        // Prewedding Royal Tradition
        GaleriFoto::create([
            'id_paket' => 7,
            'url_foto' => '/images/prewedding/tradition1.jpg',
            'judul' => 'Busana Adat Flores',
        ]);

        GaleriFoto::create([
            'id_paket' => 7,
            'url_foto' => '/images/prewedding/tradition2.jpg',
            'judul' => 'Couple dengan Aksesori Tradisional',
        ]);
    }
}
