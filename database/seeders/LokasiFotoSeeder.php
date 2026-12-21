<?php

namespace Database\Seeders;

use App\Models\LokasiFoto;
use Illuminate\Database\Seeder;

class LokasiFotoSeeder extends Seeder
{
    public function run(): void
    {
        LokasiFoto::create([
            'nama_lokasi' => 'Pantai Topeng Ende',
            'alamat' => 'Jl. Pelabuhan, Ende, NTT',
            'harga_lokasi' => 500000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Taman Budaya Ende',
            'alamat' => 'Jl. Kebun, Ende, NTT',
            'harga_lokasi' => 350000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Rumah Adat Ende',
            'alamat' => 'Jl. Tradisional, Ende, NTT',
            'harga_lokasi' => 400000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Gereja Katedral Ende',
            'alamat' => 'Jl. Gereja, Ende, NTT',
            'harga_lokasi' => 250000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Hotel Santika Ende',
            'alamat' => 'Jl. Brigjen Katamso, Ende, NTT',
            'harga_lokasi' => 300000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Kebun Bunga Nita',
            'alamat' => 'Jl. Kampung Baru, Ende, NTT',
            'harga_lokasi' => 450000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Museum Ende',
            'alamat' => 'Jl. Soekarno Hatta, Ende, NTT',
            'harga_lokasi' => 200000,
        ]);

        LokasiFoto::create([
            'nama_lokasi' => 'Rumah Klien (Custom)',
            'alamat' => 'Lokasi sesuai permintaan klien',
            'harga_lokasi' => 600000,
        ]);
    }
}
