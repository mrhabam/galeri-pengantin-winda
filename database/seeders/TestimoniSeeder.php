<?php

namespace Database\Seeders;

use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        Testimoni::create([
            'id_user' => 4,
            'id_booking' => 5,
            'rating' => 5,
            'ulasan' => 'Sangat puas dengan hasil foto lamaran kami. Tim fotografer profesional dan hasil yang luar biasa bagus!',
        ]);

        Testimoni::create([
            'id_user' => 5,
            'id_booking' => 6,
            'rating' => 5,
            'ulasan' => 'Couple session kami jadi sangat memorable. Fotografer sangat kreatif dalam memilih angle dan pose. Highly recommended!',
        ]);

        Testimoni::create([
            'id_user' => 3,
            'id_booking' => 1,
            'rating' => 4,
            'ulasan' => 'Prewedding sunset kami sangat indah. Hanya kurang sedikit dengan editing warna, tapi overall sangat puas.',
        ]);

        Testimoni::create([
            'id_user' => 4,
            'id_booking' => 5,
            'rating' => 5,
            'ulasan' => 'Ibu Winda dan timnya luar biasa! Mereka sangat profesional dan tahu betul cara membuat kami nyaman di depan kamera.',
        ]);

        Testimoni::create([
            'id_user' => 5,
            'id_booking' => 6,
            'rating' => 5,
            'ulasan' => 'Hasil fotonya natural sekali, tidak berlebihan. Kami sudah mencetak beberapa foto dan dipajang di rumah.',
        ]);
    }
}
